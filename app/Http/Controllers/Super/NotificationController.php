<?php

namespace App\Http\Controllers\Super;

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
        $notifications = Notification::where('user_id', Auth::guard('super_admin')->id())
            ->where('user_type', 'App\Models\SuperAdmin')
            ->latest()
            ->paginate(15);
            
        return view('super_admin.notification.index', compact('notifications'));
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $admin = Auth::guard('super_admin')->user();
        
        $notification = Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\SuperAdmin')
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
        Notification::where('user_id', Auth::guard('super_admin')->id())
            ->where('user_type', 'App\Models\SuperAdmin')
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return back()->with('success', 'All notifications marked as read.');
    }
}
                                                