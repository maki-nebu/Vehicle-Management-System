<?php

namespace App\Helpers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationHelper
{
    /**
     * Common logic to get the unread query for any guard
     */
    private static function getUnreadQuery($guardName = null)
    {
        $user = null;
        if ($guardName) {
            $user = Auth::guard($guardName)->user();
        } else {
            foreach (['driver', 'employee', 'department_head', 'vehicle_manager', 'fuel_actor', 'admin', 'super_admin'] as $g) {
                if (Auth::guard($g)->check()) {
                    $user = Auth::guard($g)->user();
                    break;
                }
            }
        }

        if (!$user) $user = Auth::user();
        if (!$user) return null;

        return Notification::where('user_id', $user->id)
            ->where('user_type', $user->getMorphClass())
            ->where('type', '!=', 'trip_overdue') // Hide trip overdue notifications from sidebar
            ->where('is_read', false);
    }

    public static function unreadCount($type = null)
    {
        $query = self::getUnreadQuery();
        if (!$query) return 0;

        if ($type) {
            $query->where('type', $type);
        }

        return $query->count();
    }

    public static function getUnreadNotifications($limit = 5)
    {
        $query = self::getUnreadQuery();
        if (!$query) return collect();

        return $query->latest()->take($limit)->get();
    }

    public static function create($userId, $userType, $type, $message, $link = null, $title = null, $data = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'user_type' => $userType,
            'title' => $title,
            'type' => $type,
            'message' => $message,
            'data' => $data,
            'link' => $link,
            'is_read' => false,
        ]);
    }

    // Role-specific wrappers for backward compatibility (all updated to be robust)
    public static function departmentHeadUnreadCount($type = null) { return self::unreadCount($type); }
    public static function adminUnreadCount($type = null) { return self::unreadCount($type); }
    public static function getAdminUnreadNotifications($limit = 5) { return self::getUnreadNotifications($limit); }
    public static function driverUnreadCount($type = null) { return self::unreadCount($type); }
    public static function getDriverUnreadNotifications($limit = 5) { return self::getUnreadNotifications($limit); }
    public static function employeeUnreadCount($type = null) { return self::unreadCount($type); }
    public static function superAdminUnreadCount($type = null) { return self::unreadCount($type); }
    public static function getSuperAdminUnreadNotifications($limit = 5) { return self::getUnreadNotifications($limit); }
    public static function vehicleManagerUnreadCount($type = null) { return self::unreadCount($type); }
    public static function getVehicleManagerUnreadNotifications($limit = 5) { return self::getUnreadNotifications($limit); }
}
