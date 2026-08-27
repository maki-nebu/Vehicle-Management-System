<?php

namespace App\Http\Controllers\FuelActor;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('fuel_actor')->user();
        $query = Complaint::with('replies')
            ->where('complainer_id', $user->id)
            ->where('complainer_type', get_class($user));

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $complaints = $query->latest()->paginate(10);

        // Stats for cards
        $stats = [
            'total' => Complaint::where('complainer_id', $user->id)->where('complainer_type', get_class($user))->count(),
            'pending' => Complaint::where('complainer_id', $user->id)->where('complainer_type', get_class($user))->where('status', 'pending')->count(),
            'resolved' => Complaint::where('complainer_id', $user->id)->where('complainer_type', get_class($user))->where('status', 'resolved')->count(),
        ];

        return view('fuel_actor.complaints.index', compact('complaints', 'stats'));
    }

    public function exportList(Request $request, $type)
    {
        $user = Auth::guard('fuel_actor')->user();
        $query = Complaint::where('complainer_id', $user->id)
            ->where('complainer_type', get_class($user));

        if ($request->filled('date')) $query->whereDate('created_at', $request->date);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('priority')) $query->where('priority', $request->priority);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")->orWhere('message', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = PDF::loadView('fuel_actor.complaints.export_pdf', compact('data'));
            return $pdf->download('my_complaints.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "my_complaints." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Subject', 'Priority', 'Status', 'Date'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->subject, $row->priority, $row->status, $row->created_at->format('Y-m-d H:i')]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html' || $type == 'print') {
            return view('fuel_actor.complaints.export_pdf', compact('data'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'priority' => 'required',
        ]);

        $user = Auth::guard('fuel_actor')->user();

        Complaint::create([
            'complainer_id' => $user->id,
            'complainer_type' => get_class($user),
            'company_name' => $user->company_name,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Complaint submitted successfully');
    }
    
    public function show($id)
    {
        $user = Auth::guard('fuel_actor')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->with(['replies.replier'])
            ->firstOrFail();
            
        return view('fuel_actor.complaints.show', compact('complaint'));
    }

    public function exportDetail(Request $request, $id)
    {
        $user = Auth::guard('fuel_actor')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->with(['replies.replier'])
            ->firstOrFail();
            
        $type = $request->query('type', 'pdf');

        if ($type == 'pdf') {
            $pdf = PDF::loadView('fuel_actor.complaints.single_pdf', compact('complaint'));
            return $pdf->download('complaint_#'.$complaint->id.'.pdf');
        }

        if ($type == 'doc') {
             $filename = "complaint_" . $complaint->id . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($complaint) {
                 echo view('fuel_actor.complaints.single_pdf', compact('complaint'))->render();
             }, 200, $headers);
        }

        if ($type == 'html' || $type == 'print') {
             return view('fuel_actor.complaints.single_pdf', compact('complaint'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }
}
