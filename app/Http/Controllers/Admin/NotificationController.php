<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications.
     */
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        $notifications = Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\Admin')
            ->latest()
            ->paginate(15);
            
        return view('admin.notification.index', compact('notifications'));
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $admin = Auth::guard('admin')->user();
        
        $notification = Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\Admin')
            ->findOrFail($id);
            
        $notification->update(['is_read' => true]);
        
        if ($notification->link) {
            return redirect($notification->link);
        }
        
        return back();
    }
    
    /**
     * Mark all notifications as read.
     */
    public function markAllRead()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\Admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return back()->with('success', 'All notifications marked as read.');
    }
}
