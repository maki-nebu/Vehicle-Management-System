<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\DepartmentHead;
use App\Models\Director;
use App\Models\Driver;

use App\Models\Employee;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) abort(403);

        $layout = 'admin'; // Default
        if ($user instanceof Admin) $layout = 'admin';
        elseif ($user instanceof DepartmentHead) $layout = 'department_head';
        elseif ($user instanceof Director) $layout = 'director';
        elseif ($user instanceof Driver) $layout = 'driver'; // Driver layout might be 'layouts.app' or 'layouts.driver'

        elseif ($user instanceof Employee) $layout = 'employee';

        $notifications = Notification::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->latest()
            ->paginate(15);
            
        return view('common.notifications.index', compact('notifications', 'layout'));
    }

    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = Notification::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->findOrFail($id);
            
        $notification->update(['is_read' => true]);
        
        if ($notification->link) {
            return redirect($notification->link);
        }
        
        return back();
    }
    
    public function markAllRead()
    {
        $user = Auth::user();
        Notification::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return back()->with('success', 'All notifications marked as read.');
    }
}
