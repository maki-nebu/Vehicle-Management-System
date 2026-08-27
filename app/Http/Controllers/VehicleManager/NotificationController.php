<?php

namespace App\Http\Controllers\VehicleManager;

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
        $user = Auth::guard('vehicle_manager')->user();

        $notifications = Notification::where('user_id', $user->id)
            ->where('user_type', 'App\Models\VehicleManager')
            ->latest()
            ->paginate(15);
            
        // Use admin view if generic
        return view('admin.notification.index', compact('notifications'));
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $user = Auth::guard('vehicle_manager')->user();
        
        $notification = Notification::where('user_id', $user->id)
            ->where('user_type', 'App\Models\VehicleManager')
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
        $user = Auth::guard('vehicle_manager')->user();

        Notification::where('user_id', $user->id)
            ->where('user_type', 'App\Models\VehicleManager')
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return back()->with('success', 'All notifications marked as read.');
    }
}
