<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationRedirectController extends Controller
{
    public function index()
    {
        $user = NotificationHelper::currentUser();
        $role = NotificationHelper::currentRole();
        if (!$user || !$role) {
            abort(403, 'Unauthorized');
        }

        $types = array_values(array_unique(array_filter([
            $user->getMorphClass(),
            get_class($user),
        ])));

        $notifications = Notification::where('user_id', $user->id)
            ->whereIn('user_type', $types)
            ->latest()
            ->paginate(15);

        $layouts = [
            'super_admin' => 'layouts.super',
            'admin' => 'layouts.admin',
            'vehicle_manager' => 'layouts.vehicle_manager',
            'department_head' => 'layouts.department_head',
            'driver' => 'layouts.driver',
            'employee' => 'layouts.employee',
            'director' => 'layouts.director',
            'fuel_actor' => 'layouts.fuel_actor',
        ];

        $layout = $layouts[$role] ?? 'layouts.app';

        return view('notifications.inbox', compact('notifications', 'layout'));
    }

    public function markAllRead()
    {
        $user = NotificationHelper::currentUser();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $types = array_values(array_unique(array_filter([
            $user->getMorphClass(),
            get_class($user),
        ])));

        Notification::where('user_id', $user->id)
            ->whereIn('user_type', $types)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function open($notificationId)
    {
        $role = NotificationHelper::currentRole();
        $user = NotificationHelper::currentUser();

        if (!$role || !$user) {
            abort(403, 'Unauthorized');
        }

        $types = array_values(array_unique(array_filter([
            $user->getMorphClass(),
            get_class($user),
        ])));

        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $user->id)
            ->whereIn('user_type', $types)
            ->first();

        if (!$notification) {
            abort(404);
        }

        $notification->update(['is_read' => true]);

        $link = DB::table('notification_links')
            ->where('notification_id', $notificationId)
            ->where('receiver_role', $role)
            ->first();

        if ($link && $link->route_name && \Illuminate\Support\Facades\Route::has($link->route_name)) {
            try {
                $route = app('router')->getRoutes()->getByName($link->route_name);
                $params = [];
                $parameter = $link->vehicle_request_id ?: $link->fuel_request_id;
                if ($route) {
                    preg_match_all('/\{([^}]+)\}/', $route->uri(), $names);
                    foreach ($names[1] as $name) {
                        $optional = str_ends_with($name, '?');
                        $name = rtrim($name, '?');
                        if ($name === 'company_name') {
                            $company = $user->company_name ?? null;
                            if ($company) {
                                $params['company_name'] = $company;
                            }
                            continue;
                        }
                        if ($parameter && !isset($params[$name])) {
                            $params[$name] = $parameter;
                            $parameter = null;
                            continue;
                        }
                        if (!$optional && !isset($params[$name])) {
                            $params = [];
                            break;
                        }
                    }
                }
                if ($params !== [] || ($route && !str_contains($route->uri(), '{'))) {
                    return redirect()->route($link->route_name, $params);
                }
            } catch (\Throwable $e) {
                // Fall through to the stored URL.
            }
        }

        if (!empty($notification->link)) {
            return redirect($notification->link);
        }

        return redirect()->route('notifications.inbox');
    }
}
