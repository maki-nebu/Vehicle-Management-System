<?php

namespace App\Services;

use App\Helpers\NotificationHelper;
use App\Models\Admin;
use App\Models\BureauInactivityAlert;
use App\Models\Complaint;
use App\Models\DepartmentHead;
use App\Models\Director;
use App\Models\Employee;
use App\Models\EmployeeRequest;
use App\Models\FuelRequest;
use App\Models\Log;
use App\Models\Report;
use App\Models\SuperAdmin;
use App\Models\VehicleRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class BureauInactivityService
{
    public const INACTIVITY_DAYS = 21; // 3 weeks

    /**
     * Determine the most recent system activity timestamp for a given bureau.
     */
    public static function getLastActivityForCompany(string $companyName): ?Carbon
    {
        $timestamps = [];

        $adminLastAct = Admin::where('company_name', $companyName)->max('last_activity_at');
        $adminUpdated = Admin::where('company_name', $companyName)->max('updated_at');
        $reportUpdated = Report::where('company_name', $companyName)->max('updated_at');
        $complaintUpdated = Complaint::where('company_name', $companyName)->max('updated_at');
        $fuelUpdated = FuelRequest::where('company_name', $companyName)->max('updated_at');

        foreach ([$adminLastAct, $adminUpdated, $reportUpdated, $complaintUpdated, $fuelUpdated] as $ts) {
            if ($ts) {
                $timestamps[] = Carbon::parse($ts);
            }
        }

        $directorIds = Director::where('company_name', $companyName)->pluck('id');
        $headIds = DepartmentHead::where('company_name', $companyName)->pluck('id');
        if ($directorIds->isNotEmpty() || $headIds->isNotEmpty()) {
            $vReqMax = VehicleRequest::where(function ($q) use ($directorIds, $headIds) {
                if ($directorIds->isNotEmpty()) {
                    $q->orWhereIn('director_id', $directorIds);
                }
                if ($headIds->isNotEmpty()) {
                    $q->orWhereIn('department_head_id', $headIds);
                }
            })->max('updated_at');

            if ($vReqMax) {
                $timestamps[] = Carbon::parse($vReqMax);
            }
        }

        $employeeIds = Employee::where('company_name', $companyName)->pluck('id');
        if ($employeeIds->isNotEmpty()) {
            $eReqMax = EmployeeRequest::whereIn('employee_id', $employeeIds)->max('updated_at');
            if ($eReqMax) {
                $timestamps[] = Carbon::parse($eReqMax);
            }
        }

        if (empty($timestamps)) {
            return null;
        }

        usort($timestamps, fn (Carbon $a, Carbon $b) => $b->timestamp <=> $a->timestamp);
        return $timestamps[0];
    }

    /**
     * Scan all bureaus and automatically create/notify 3-week inactivity alerts.
     */
    public static function syncAndCheck(bool $force = false): void
    {
        $cacheKey = 'bureau_inactivity_last_sync';
        if (!$force && Cache::has($cacheKey)) {
            return;
        }
        Cache::put($cacheKey, true, now()->addMinutes(5));

        $companies = Admin::select('company_name')
            ->distinct()
            ->whereNotNull('company_name')
            ->pluck('company_name');

        if ($companies->isEmpty()) {
            return;
        }

        $superAdmins = SuperAdmin::all();

        foreach ($companies as $companyName) {
            $lastActivity = self::getLastActivityForCompany($companyName);
            if (!$lastActivity) {
                continue;
            }

            $daysInactive = (int) $lastActivity->diffInDays(now());
            if ($daysInactive < self::INACTIVITY_DAYS) {
                continue;
            }

            $existingAlert = BureauInactivityAlert::where('company_name', $companyName)
                ->orderBy('id', 'desc')
                ->first();

            // Reuse existing alert if still pending, or if already responded in the current inactivity stretch
            if ($existingAlert && $existingAlert->status === 'pending') {
                $existingAlert->update([
                    'last_activity_at' => $lastActivity,
                    'days_inactive' => $daysInactive,
                ]);
                continue;
            }

            if ($existingAlert && $existingAlert->status === 'responded' && $existingAlert->responded_at) {
                // Only trigger a new alert if they became active after responding and went 21+ days inactive again
                if ($lastActivity->lte($existingAlert->responded_at)) {
                    $existingAlert->update([
                        'days_inactive' => $daysInactive,
                    ]);
                    continue;
                }
            }

            // Create new automatic 3-week inactivity alert
            $alert = BureauInactivityAlert::create([
                'company_name' => $companyName,
                'last_activity_at' => $lastActivity,
                'days_inactive' => $daysInactive,
                'status' => 'pending',
                'notified_at' => now(),
            ]);

            // Notify all Super Admins
            foreach ($superAdmins as $sa) {
                NotificationHelper::create(
                    $sa->id,
                    'App\Models\SuperAdmin',
                    'bureau_inactivity',
                    "{$companyName} has not used the system for {$daysInactive} days (3+ weeks).",
                    route('super_admin.information.show', $companyName),
                    'Bureau Inactive (3+ Weeks)',
                    [
                        'alert_id' => $alert->id,
                        'company_name' => $companyName,
                        'days_inactive' => $daysInactive,
                    ]
                );
            }

            // Notify Bureau Admins
            $bureauAdmins = Admin::where('company_name', $companyName)->get();
            foreach ($bureauAdmins as $bAdmin) {
                NotificationHelper::create(
                    $bAdmin->id,
                    'App\Models\Admin',
                    'bureau_inactivity',
                    "Your bureau ({$companyName}) has not used the system for {$daysInactive} days. Please submit your reason.",
                    route('admin.dashboard', ['company_name' => $companyName]),
                    'System Inactivity Notice (3+ Weeks)',
                    [
                        'alert_id' => $alert->id,
                        'company_name' => $companyName,
                        'days_inactive' => $daysInactive,
                    ]
                );
            }

            Log::create([
                'action' => "Automatic 3-Week Inactivity Alert: {$companyName} ({$daysInactive} days)",
                'user_id' => null,
            ]);
        }
    }
}

