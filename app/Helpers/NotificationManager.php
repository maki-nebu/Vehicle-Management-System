<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Models\SuperAdmin;

class NotificationManager
{
    /**
     * Create notification for bureau registration
     */
    public static function createBureauRequestNotification($companyRequest)
    {
        $superAdmins = SuperAdmin::all();
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'bureau_request',
                "New bureau registration: " . ($companyRequest->company_name ?? 'Unknown Company') . " submitted application",
                route('super_admin.requests.show', $companyRequest->id),
                'Bureau Registration Request'
            );
        }
    }

    /**
     * Create notification for new report submission
     */
    public static function createReportNotification($report)
    {
        $superAdmins = SuperAdmin::all();
        $companyName = optional($report->admin)->company_name ?? 'Unknown Bureau';
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'report',
                "New maintenance report submitted by " . $companyName,
                route('super_admin.reports.show', $report->id),
                'Fleet Maintenance Report'
            );
        }
    }

    /**
     * Create notification for vehicle request
     */
    public static function createVehicleRequestNotification($vehicleRequest)
    {
        $superAdmins = SuperAdmin::all();
        $employeeName = optional($vehicleRequest->employee)->name ?? 'Staff Member';
        $companyName = optional($vehicleRequest->employee)->company_name ?? 'Bureau';
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'receive_request',
                $employeeName . " from " . $companyName . " requested transportation",
                '#',
                'Vehicle Request Filed'
            );
        }
    }

    /**
     * Create notification for new admin creation
     */
    public static function createAdminNotification($adminUser)
    {
        $superAdmins = SuperAdmin::all();
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'user_created',
                $adminUser->name . " created admin access for " . ($adminUser->company_name ?? 'Bureau'),
                route('super_admin.admins.show', $adminUser->id),
                'New Administrator Account'
            );
        }
    }

    /**
     * Create notification for fuel request
     */
    public static function createFuelRequestNotification($fuelRequest)
    {
        $superAdmins = SuperAdmin::all();
        $employeeName = optional($fuelRequest->employee)->name ?? 'Staff Member';
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'fuel_request',
                $employeeName . " requested fuel card authorization",
                '#',
                'Fuel Card Request'
            );
        }
    }

    /**
     * Create notification for system complaints
     */
    public static function createComplaintNotification($complaint)
    {
        $superAdmins = SuperAdmin::all();
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                'security',
                "Complaint filed: " . \Str::limit($complaint->issue_description ?? 'System issue', 50),
                '#',
                'System Issue Reported'
            );
        }
    }

    /**
     * Create system maintenance notification
     */
    public static function createSystemNotification($title, $message, $type = 'system_alert', $link = '#')
    {
        $superAdmins = SuperAdmin::all();
        
        foreach ($superAdmins as $admin) {
            NotificationHelper::create(
                $admin->id,
                SuperAdmin::class,
                $type,
                $message,
                $link,
                $title
            );
        }
    }
}