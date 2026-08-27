<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;

        $query = Complaint::with(['complainer', 'department', 'replies']);

        if ($company_name) {
            $query->where('company_name', $company_name);
        } else {
            $query->where('id', 0);
        }

        // Filter by actor type
        if ($request->has('actor_type') && $request->actor_type) {
            $actorTypeMap = [
                'fuel_actor' => 'App\Models\FuelActor',
                'driver' => 'App\Models\Driver',
                'employee' => 'App\Models\Employee',
                'department_head' => 'App\Models\DepartmentHead',
            ];
            if (isset($actorTypeMap[$request->actor_type])) {
                $query->where('complainer_type', $actorTypeMap[$request->actor_type]);
            }
        }

        // Filter by department
        if ($request->has('department_id') && $request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by reply status (unreplied / replied)
        if ($request->has('reply_status') && $request->reply_status) {
            if ($request->reply_status === 'unreplied') {
                $query->whereDoesntHave('replies');
            } elseif ($request->reply_status === 'replied') {
                $query->whereHas('replies');
            }
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $complaints = $query->latest()->paginate(10)->appends($request->all());
        $departments = [];
        if ($company_name) {
            $departments = \App\Models\Department::where('company_name', $company_name)->get();
        }
        
        $actorTypes = [
            'fuel_actor' => 'Fuel Actor',
            'driver' => 'Driver',
            'employee' => 'Employee',
            'department_head' => 'Department Head',
        ];
        
        $stats = [
            'total' => Complaint::where('company_name', $company_name)->count(),
            'pending' => Complaint::where('company_name', $company_name)->where('status', 'pending')->count(),
            'in_progress' => Complaint::where('company_name', $company_name)->where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('company_name', $company_name)->where('status', 'resolved')->count(),
            'unreplied' => Complaint::where('company_name', $company_name)->whereDoesntHave('replies')->count(),
            'high_priority' => Complaint::where('company_name', $company_name)->where('priority', 'high')->where('status', '!=', 'resolved')->count(),
        ];

        return view('vehicle_manager.complaints.index', compact('complaints', 'departments', 'actorTypes', 'stats'));
    }

    public function show($id)
    {
        $complaint = Complaint::with(['replies.replier', 'complainer', 'department'])->findOrFail($id);
        return view('vehicle_manager.complaints.show', compact('complaint'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required']);

        $complaint = Complaint::findOrFail($id);

        ComplaintReply::create([
            'complaint_id' => $complaint->id,
            'replier_id' => Auth::guard('vehicle_manager')->id(),
            'replier_type' => 'App\Models\VehicleManager',
            'message' => $request->message,
        ]);
        
        if($complaint->status == 'pending'){
            $complaint->status = 'in_progress';
            $complaint->save();
        }

        try {
            \App\Models\Notification::create([
                'user_id' => $complaint->complainer_id,
                'user_type' => $complaint->complainer_type,
                'message' => 'Your complaint "' . \Illuminate\Support\Str::limit($complaint->subject, 50) . '" has received a response.',
                'type' => 'complaint_reply',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {}

        return redirect()->back()->with('success', 'Reply sent successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->status = $request->status;
        $complaint->save();

        try {
            $statusLabels = [
                'pending' => 'Pending',
                'in_progress' => 'In Progress', 
                'resolved' => 'Resolved',
                'rejected' => 'Rejected',
            ];
            \App\Models\Notification::create([
                'user_id' => $complaint->complainer_id,
                'user_type' => $complaint->complainer_type,
                'message' => 'Your complaint "' . \Illuminate\Support\Str::limit($complaint->subject, 50) . '" status is now: ' . ($statusLabels[$request->status] ?? ucfirst($request->status)),
                'type' => 'complaint_status',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {}

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->replies()->delete();
        $complaint->delete();

        return redirect()->route('vehicle_manager.complaints.index')->with('success', 'Complaint deleted successfully');
    }

    public function exportDetail(Request $request, $id)
    {
        $complaint = Complaint::with(['replies.replier', 'complainer', 'department'])->findOrFail($id);
        $type = $request->query('type', 'pdf');

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.complaints.pdf', compact('complaint'));
            return $pdf->download('complaint_' . $complaint->id . '.pdf');
        }

        // Word Export (Simple HTML wrapper)
        if ($type == 'doc') {
             $filename = "complaint_" . $complaint->id . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($complaint) {
                 echo view('admin.complaints.pdf', compact('complaint'))->render();
             }, 200, $headers);
        }

        // HTML View (No Auto Print)
        if ($type == 'html') {
             return view('admin.complaints.pdf', compact('complaint'))->with('print', false);
        }

        // Print View (Auto Print)
        if ($type == 'print') {
            return view('admin.complaints.pdf', compact('complaint'))->with('print', true);
        }

        return redirect()->back()->with('error', 'Invalid export type selected.');
    }

    public function exportList(Request $request, $type)
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;

        $query = Complaint::with(['complainer', 'department']);

        if ($company_name) {
            $query->where('company_name', $company_name);
        }

        // Apply filters (matching index)
        if ($request->has('actor_type') && $request->actor_type) {
            $actorTypeMap = [
                'fuel_actor' => 'App\Models\FuelActor',
                'driver' => 'App\Models\Driver',
                'employee' => 'App\Models\Employee',
                'department_head' => 'App\Models\DepartmentHead',
            ];
            if (isset($actorTypeMap[$request->actor_type])) {
                $query->where('complainer_type', $actorTypeMap[$request->actor_type]);
            }
        }
        if ($request->has('department_id') && $request->department_id) $query->where('department_id', $request->department_id);
        if ($request->has('status') && $request->status) $query->where('status', $request->status);
        if ($request->has('priority') && $request->priority) $query->where('priority', $request->priority);
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")->orWhere('message', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vehicle_manager.complaints.export_pdf', compact('data'));
            return $pdf->download('complaints_report.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "complaints_report." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Subject', 'From', 'Type', 'Priority', 'Status', 'Date'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->subject, 
                        $row->complainer->name ?? 'Unknown',
                        class_basename($row->complainer_type),
                        $row->priority, 
                        $row->status, 
                        $row->created_at->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html' || $type == 'print') {
            return view('vehicle_manager.complaints.export_pdf', compact('data'))->with('print', ($type == 'print'));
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

        $user = auth()->user();

        Complaint::create([
            'complainer_id' => $user->id,
            'complainer_type' => get_class($user),
            'department_id' => $user->department_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'pending',
            'company_name' => $user->company_name,
        ]);

        return redirect()->back()->with('success', 'Complaint submitted successfully to System Administrator');
    }
}
