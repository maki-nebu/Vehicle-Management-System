<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_department_complaints,department_head')->only(['index', 'show']);
        $this->middleware('permission:reply_to_complaints,department_head')->only(['reply']);
    }

    public function index(Request $request)
    {
        $user = Auth::guard('department_head')->user();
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

        return view('department_head.complaints.index', compact('complaints', 'stats'));
    }

    public function create()
    {
        return view('department_head.complaints.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'priority' => 'required',
        ]);

        $user = Auth::guard('department_head')->user();

        // In this system, DepartmentHead's ID often corresponds to the Department ID they manage
        // or they have a 'department' field which might be an ID. 
        // We'll try to find a valid department_id or leave it null as the DB allows.
        $dept_id = null;
        if (isset($user->department_id)) {
            $dept_id = $user->department_id;
        } elseif (isset($user->department) && is_numeric($user->department)) {
            $dept_id = $user->department;
        } else {
            // Fallback to DH ID if we can verify a department exists with that ID
            $dept_id = $user->id;
        }

        Complaint::create([
            'complainer_id' => $user->id,
            'complainer_type' => get_class($user),
            'department_id' => $dept_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        // Notify Vehicle Manager
        try {
            $company_name = $user->company_name ?? null;
            if($company_name) {
                $vms = \App\Models\VehicleManager::where('company_name', $company_name)->get();
                foreach($vms as $vm) {
                    \App\Helpers\NotificationHelper::create(
                        $vm->id,
                        'App\Models\VehicleManager',
                        'new_complaint',
                        "New Complaint from Dept Head {$user->name}: " . \Illuminate\Support\Str::limit($request->subject, 30),
                        route('vehicle_manager.complaints.index')
                    );
                }
            }
        } catch (\Exception $e) {}

        return redirect()->route('department.complaints.index')->with('success', 'Complaint submitted successfully');
    }

    public function show($id)
    {
        // Enforce access control: ONLY my complaint
        $complaint = Complaint::with(['replies.replier', 'complainer'])->findOrFail($id);
        $user = Auth::guard('department_head')->user();
        
        $isMyComplaint = ($complaint->complainer_id == $user->id && $complaint->complainer_type == get_class($user));

        if (!$isMyComplaint) {
            abort(403);
        }

        return view('department_head.complaints.show', compact('complaint'));
    }

    public function edit($id)
    {
        $user = Auth::guard('department_head')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->where('status', 'pending')
            ->firstOrFail();
            
        return view('department_head.complaints.edit', compact('complaint'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('department_head')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->where('status', 'pending')
            ->firstOrFail();

        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            'priority' => 'required',
        ]);

        $complaint->update([
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
        ]);

        return redirect()->route('department.complaints.index')->with('success', 'Complaint updated successfully');
    }

    public function destroy($id)
    {
        $user = Auth::guard('department_head')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->where('status', 'pending')
            ->firstOrFail();

        $complaint->delete();

        return redirect()->route('department.complaints.index')->with('success', 'Complaint deleted successfully');
    }

    public function reply(Request $request, $id)
    {
        // Keep existing reply logic if it was used for something (though usually DHs submit, they might reply to admin?)
        $request->validate(['message' => 'required']);
        $user = Auth::guard('department_head')->user();

        ComplaintReply::create([
            'complaint_id' => $id,
            'replier_id' => $user->id,
            'replier_type' => get_class($user),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Reply sent');
    }

    public function exportList(Request $request, $type)
    {
        $user = Auth::guard('department_head')->user();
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
            $pdf = \PDF::loadView('department_head.complaints.export_pdf', compact('data'));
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

        if ($type == 'html') {
            return view('department_head.complaints.export_pdf', compact('data'));
        }

        return redirect()->back();
    }

    public function exportDetail(Request $request, $id)
    {
        $user = Auth::guard('department_head')->user();
        $complaint = Complaint::where('id', $id)
            ->where('complainer_id', $user->id)
            ->where('complainer_type', get_class($user))
            ->with(['replies.replier', 'department'])
            ->firstOrFail();

        $type = $request->query('type', 'pdf');

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('department_head.complaints.single_pdf', compact('complaint'));
            return $pdf->download('complaint_#'.$complaint->id.'.pdf');
        }

        // Word Export
        if ($type == 'doc') {
             $filename = "complaint_" . $complaint->id . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($complaint) {
                 echo view('department_head.complaints.single_pdf', compact('complaint'))->render();
             }, 200, $headers);
        }

        // HTML / Print View
        if ($type == 'html' || $type == 'print') {
             return view('department_head.complaints.single_pdf', compact('complaint'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }
}
