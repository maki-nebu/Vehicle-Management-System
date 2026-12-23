<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Services\JsonTranslation;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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
        
        // If this is an AJAX request, return JSON
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => $notification->link ?: route('super_admin.dashboard')
            ]);
        }
        
        if ($notification->link) {
            return redirect($notification->link);
        }
        
        return redirect()->route('super_admin.dashboard');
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

    /**
     * API: Get unread notifications for real-time updates
     */
    public function getUnreadNotifications()
    {
        $admin = Auth::guard('super_admin')->user();
        
        $notifications = Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\SuperAdmin')
            ->where('type', '!=', 'trip_overdue') // Hide trip overdue notifications from sidebar
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get()
            ->each(function ($notification) {
                $notification->title = JsonTranslation::translate($notification->title ?: 'System Notification');
                $notification->message = JsonTranslation::translate($notification->message);
            });
            
        $count = Notification::where('user_id', $admin->id)
            ->where('user_type', 'App\Models\SuperAdmin')
            ->where('type', '!=', 'trip_overdue')
            ->where('is_read', false)
            ->count();
            
        return response()->json([
            'notifications' => $notifications,
            'count' => $count
        ]);
    }

    /**
     * API: Check for new notifications since timestamp
     */
    public function checkNewNotifications(Request $request)
    {
        $admin = Auth::guard('super_admin')->user();
        $since = $request->get('since');
        
        if ($since) {
            $sinceDate = Carbon::createFromTimestamp($since / 1000);
            
            $newCount = Notification::where('user_id', $admin->id)
                ->where('user_type', 'App\Models\SuperAdmin')
                ->where('type', '!=', 'trip_overdue')
                ->where('is_read', false)
                ->where('created_at', '>', $sinceDate)
                ->count();
                
            $totalCount = Notification::where('user_id', $admin->id)
                ->where('user_type', 'App\Models\SuperAdmin')
                ->where('type', '!=', 'trip_overdue')
                ->where('is_read', false)
                ->count();
                
            return response()->json([
                'hasNew' => $newCount > 0,
                'newCount' => $newCount,
                'count' => $totalCount
            ]);
        }
        
        return response()->json([
            'hasNew' => false,
            'newCount' => 0,
            'count' => 0
        ]);
    }
}
                                                