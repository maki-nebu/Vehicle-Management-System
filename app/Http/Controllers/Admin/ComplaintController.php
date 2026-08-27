<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintReply;

use App\Models\Driver;
use App\Models\Employee;
use App\Models\DepartmentHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_complaints,admin');
    }

    public function index(Request $request)
    {
        $query = Complaint::with(['complainer', 'department', 'replies']);

        // Filter by actor type
        if ($request->has('actor_type') && $request->actor_type) {
            $actorTypeMap = [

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

        // Filter by date
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // Search by subject or message
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $complaints = $query->latest()->paginate(10)->appends($request->all());
        $departments = \App\Models\Department::all();
        
        // Actor types for filter dropdown
        $actorTypes = [

            'driver' => 'Driver',
            'employee' => 'Employee',
            'department_head' => 'Department Head',
        ];
        
        // Statistics for dashboard cards
        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('status', 'resolved')->count(),
            'unreplied' => Complaint::whereDoesntHave('replies')->count(),
            'high_priority' => Complaint::where('priority', 'high')->where('status', '!=', 'resolved')->count(),
        ];

        return view('admin.complaints.index', compact('complaints', 'departments', 'actorTypes', 'stats'));
    }

    public function show($id)
    {
        $complaint = Complaint::with(['replies.replier', 'complainer', 'department'])->findOrFail($id);
        return view('admin.complaints.show', compact('complaint'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required']);

        $complaint = Complaint::findOrFail($id);

        ComplaintReply::create([
            'complaint_id' => $complaint->id,
            'replier_id' => Auth::guard('admin')->id(),
            'replier_type' => 'App\Models\Admin',
            'message' => $request->message,
        ]);
        
        // Auto-update status to in_progress if it was pending
        if($complaint->status == 'pending'){
            $complaint->status = 'in_progress';
            $complaint->save();
        }

        // Create notification for the complainer
        try {
            \App\Models\Notification::create([
                'user_id' => $complaint->complainer_id,
                'user_type' => $complaint->complainer_type,
                'message' => 'Your complaint "' . \Illuminate\Support\Str::limit($complaint->subject, 50) . '" has received a response.',
                'type' => 'complaint_reply',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {
            // Silently fail if notification creation fails
        }

        return redirect()->back()->with('success', 'Reply sent successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->status = $request->status;
        $complaint->save();

        // Create notification for the complainer about status update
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
        } catch (\Exception $e) {
            // Silently fail if notification creation fails
        }

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->replies()->delete(); // Delete related replies first
        $complaint->delete();

        return redirect()->route('admin.complaints.index')->with('success', 'Complaint deleted successfully');
    }

    public function export(Request $request, $id)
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
}
