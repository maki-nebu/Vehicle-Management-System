<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationRedirectController extends Controller
{
    public function open($notificationId)
    {
        // 1. Identify Role
        // We check all guards to see which one is logged in
        $role = null;
        if (Auth::guard('driver')->check()) $role = 'driver';
        elseif (Auth::guard('employee')->check()) $role = 'employee';
        elseif (Auth::guard('fuel_actor')->check()) $role = 'fuel_actor';
        elseif (Auth::guard('vehicle_manager')->check()) $role = 'vehicle_manager';
        elseif (Auth::guard('director')->check()) $role = 'director';
        elseif (Auth::guard('department_head')->check()) $role = 'department_head';
        elseif (Auth::guard('admin')->check()) $role = 'admin';
        elseif (Auth::guard('super_admin')->check()) $role = 'super_admin';
        
        if (!$role) {
            abort(403, 'Unauthorized');
        }

        // 2. Fetch Link Logic
        $link = DB::table('notification_links')
            ->where('notification_id', $notificationId)
            ->where('receiver_role', $role)
            ->first();

        // 3. Mark Notification as Read
        // Use 'app_notifications' table as define in App\Models\Notification
        DB::table('app_notifications')
            ->where('id', $notificationId)
            ->update(['is_read' => 1, 'updated_at' => now()]);

        // 4. Fallback if no specific link logic exists
        if (!$link) {
            // Retain original behavior: use the link column from notification if available
            $notification = DB::table('app_notifications')->where('id', $notificationId)->first();
            if ($notification && isset($notification->link)) {
                return redirect($notification->link);
            }
            // Default fallbacks per role
             if ($role == 'driver') return redirect()->route('driver.dashboard');
             if ($role == 'employee') return redirect()->route('employee.dashboard');
             return redirect('/');
        }

        // 5. Redirect based on ID
        if ($link->vehicle_request_id) {
            return redirect()->route($link->route_name, $link->vehicle_request_id);
        }

        if ($link->fuel_request_id) {
            return redirect()->route($link->route_name, $link->fuel_request_id);
        }
        
        // If route_name exists but IDs are null (e.g. static page)
        if ($link->route_name) {
             // Check if route requires parameters, if not, redirect
             return redirect()->route($link->route_name);
        }

        abort(404);
    }
}
