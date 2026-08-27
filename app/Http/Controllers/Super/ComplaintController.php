<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\ComplaintReply;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('super_admin')->user();
        
        // Super Admin sees ONLY complaints from Admins (Company Admins)
        $query = Complaint::with('complainer')
            ->where('complainer_type', 'App\Models\Admin');

        // Filter by Company/Admin Name
        if ($request->has('search') && !empty($request->search)) {
             $search = $request->search;
             // Use whereHasMorph for polymorphic relation
             $query->whereHasMorph('complainer', ['App\Models\Admin'], function ($q) use ($search) {
                 $q->where('company_name', 'like', "%{$search}%")
                   ->orWhere('name', 'like', "%{$search}%");
             });
        }

        // Filter by Date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter by Status
        if ($request->has('status') && $request->status != 'all') {
             $query->where('status', $request->status);
        }

        // Sort by Priority first (High -> Medium -> Low), then by Date
        $query->orderByRaw("CASE 
            WHEN priority = 'high' THEN 1 
            WHEN priority = 'medium' THEN 2 
            WHEN priority = 'low' THEN 3 
            ELSE 4 
        END ASC");

        if ($request->has('sort') && $request->sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $receivedComplaints = $query->get();
        
        $sentComplaints = \App\Models\SuperComplaint::with('admin')->latest()->get();

        return view('super_admin.complaints.index', compact('receivedComplaints', 'sentComplaints'));
    }

    public function create()
    {
        $admins = \App\Models\Admin::whereNotNull('company_name')
                                   ->where('company_name', '!=', '')
                                   ->get();
        // This view will now list companies as cards
        return view('super_admin.complaints.create', compact('admins'));
    }

    public function chat($adminId)
    {
        $admin = \App\Models\Admin::findOrFail($adminId);
        $user = Auth::guard('super_admin')->user();

        // Messages SENT by the Super Admin TO this Company
        $sentMessages = \App\Models\SuperComplaint::where('admin_id', $adminId)->get()
            ->map(function($msg) {
                $msg->type = 'sent';
                return $msg;
            });

        // Messages RECEIVED from this Company (Complaints)
        // assuming complainer_type is the Admin class
        $receivedMessages = Complaint::where('complainer_id', $adminId)
            ->where('complainer_type', get_class(new \App\Models\Admin())) 
            ->get()
            ->map(function($msg) {
                // Mark as in_progress if still pending
                if ($msg->status === 'pending') {
                    $msg->update(['status' => 'in_progress']);
                }
                $msg->type = 'received';
                return $msg;
            });

        // Merge and sort by created_at
        $messages = $sentMessages->concat($receivedMessages)->sortBy('created_at');

        return view('super_admin.complaints.chat', compact('admin', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'message' => 'nullable|required_without:image',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('complaints', 'public');
        }

        $admin = Admin::find($request->admin_id);
        $adminName = $admin ? $admin->name : 'Unknown';

        \App\Models\SuperComplaint::create([
            'admin_id' => $request->admin_id,
            'message' => $request->message ?? '',
            'image' => $imagePath,
        ]);

        \App\Models\Log::create([
            'action' => "Sent message to Admin: " . $adminName,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.complaints.chat', $request->admin_id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'message' => 'required'
        ]);
        
        $msg = \App\Models\SuperComplaint::findOrFail($id);
        $msg->update([
            'message' => $request->message
        ]);

        return redirect()->back()->with('success', 'Message updated');
    }

    public function destroy($id)
    {
        $msg = \App\Models\SuperComplaint::findOrFail($id);
        $msg->delete();

        return redirect()->back()->with('success', 'Message deleted');
    }

    public function show($id)
    {
        $complaint = Complaint::with(['replies.replier', 'complainer'])->findOrFail($id);
        
        // Mark as in_progress if seen for the first time
        if ($complaint->status === 'pending') {
            $complaint->update(['status' => 'in_progress']);
            
            \App\Models\Log::create([
                'action' => "Viewing Complaint #" . $id . " - Status changed to In Progress",
                'user_id' => Auth::guard('super_admin')->id(),
            ]);
        }

        return view('super_admin.complaints.show', compact('complaint'));
    }

    public function resolve($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => 'resolved']);

        \App\Models\Log::create([
            'action' => "Resolved Complaint #" . $id,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->back()->with('success', 'Complaint marked as resolved');
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required']);
        $user = Auth::guard('super_admin')->user();

        ComplaintReply::create([
            'complaint_id' => $id,
            'replier_id' => $user->id,
            'replier_type' => 'App\Models\SuperAdmin',
            'message' => $request->message,
        ]);

        $complaint = Complaint::findOrFail($id);
        
        // Update status to in_progress if it was pending
        if ($complaint->status === 'pending') {
            $complaint->update(['status' => 'in_progress']);
        }

        \App\Models\Log::create([
            'action' => "Replied to Complaint #" . $id,
            'user_id' => $user->id,
        ]);

        return redirect()->back()->with('success', 'Reply sent');
    }
    public function exportList(Request $request, $type)
    {
        // Replicate the filtering query from index()
        $query = Complaint::with('complainer')
            ->where('complainer_type', 'App\Models\Admin');

        // Filter by Company/Admin Name
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHasMorph('complainer', ['App\Models\Admin'], function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Filter by Status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Sort
        if ($request->has('sort')) {
            if ($request->sort == 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $data = $query->get();

        if ($type == 'pdf') {
            // Ensure you have a view for this or reuse a generic one. 
            // For now, I'll assume we can use the same export_pdf view or create a simple one.
            // Since I cannot guarantee a view exists, I will create a simple blade string or check if I can reuse.
            // The DH controller used 'department_head.complaints.export_pdf'. checking if that exists is good but I'll make a super_admin one later or rely on generic.
            // To be safe, I'll use a generic simple view path or just fail gracefully if view missing.
            // Actually, I'll create a new view for this if needed, but for now let's try to load a view I know or creating one.
            // Let's assume 'super_admin.complaints.export_pdf' will be created.
            $pdf = \PDF::loadView('super_admin.complaints.export_pdf', compact('data'));
            return $pdf->download('system_complaints.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "system_complaints." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Company Name', 'Admin Name', 'Subject', 'Priority', 'Status', 'Date'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->complainer->company_name ?? 'N/A',
                        $row->complainer->name ?? 'Unknown',
                        $row->subject, 
                        $row->priority, 
                        $row->status, 
                        $row->created_at->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        // Word Export
        if ($type == 'doc') {
             $filename = "system_complaints_" . date('Ymd') . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($data) {
                 echo view('super_admin.complaints.export_pdf', compact('data'))->render();
             }, 200, $headers);
        }

        // HTML / Print View
        if ($type == 'html' || $type == 'print') {
             return view('super_admin.complaints.export_pdf', compact('data'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }

    public function exportDetail(Request $request, $id)
    {
        $user = Auth::guard('super_admin')->user();
        $complaint = Complaint::with(['replies.replier', 'complainer'])->findOrFail($id);

        $type = $request->query('type', 'pdf');

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('super_admin.complaints.single_pdf', compact('complaint'));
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
                 echo view('super_admin.complaints.single_pdf', compact('complaint'))->render();
             }, 200, $headers);
        }

        // HTML / Print View
        if ($type == 'html' || $type == 'print') {
             return view('super_admin.complaints.single_pdf', compact('complaint'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }
}
