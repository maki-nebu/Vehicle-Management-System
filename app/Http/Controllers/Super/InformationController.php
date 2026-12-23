<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\BureauInactivityAlert;
use App\Models\Car;
use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\Director;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\EmployeeRequest;
use App\Models\FuelRequest;
use App\Models\Setting;
use App\Models\VehicleRequest;
use App\Services\BureauInactivityService;
use Illuminate\Support\Str;

class InformationController extends Controller
{
    public function index()
    {
        // Automatically detect bureaus inactive for 3+ weeks
        BureauInactivityService::syncAndCheck();

        $companies = Admin::select('company_name')->distinct()->whereNotNull('company_name')->get();
        $inactiveBureaus = collect();

        foreach ($companies as $company) {
            $companyName = $company->company_name;
            $stats = $this->getBureauNumericStats($companyName);

            $company->drivers_count = $stats['drivers'];
            $company->employees_count = $stats['employees'];
            $company->department_heads_count = $stats['heads'];
            $company->directors_count = $stats['directors'];
            $company->cars_count = $stats['vehicles'];
            $company->trips_count = $stats['trips'];

            $admin = Admin::where('company_name', $companyName)->first();
            $company->admin_name = $admin ? $admin->name : 'Unknown';
            $company->logo_url = $this->getCompanyLogoUrl($companyName, $admin);
            $company->logo = $company->logo_url;

            $activity = $this->getCompanyActivityData($companyName);
            $company->last_activity_at = $activity['lastActivity'];
            $company->days_inactive = $activity['daysInactive'];
            $company->inactivity_alert = $activity['inactivityAlert'];
            $company->is_inactive = ($activity['daysInactive'] >= BureauInactivityService::INACTIVITY_DAYS)
                || ($activity['inactivityAlert'] && $activity['inactivityAlert']->status === 'pending');

            if ($company->is_inactive) {
                $inactiveBureaus->push($company);
            }
        }

        return view('super_admin.information.index', compact('companies', 'inactiveBureaus'));
    }

    public function show($companyName)
    {
        $companyName = urldecode($companyName);
        BureauInactivityService::syncAndCheck();

        $admin = Admin::where('company_name', $companyName)->first();
        if (!$admin) {
            return redirect()->route('super_admin.information.index')->with('error', 'Company not found');
        }

        $stats = $this->getBureauNumericStats($companyName);
        $companyLogo = $this->getCompanyLogoUrl($companyName, $admin);
        $activity = $this->getCompanyActivityData($companyName);

        return view('super_admin.information.show', [
            'admin' => $admin,
            'stats' => $stats,
            'companyName' => $companyName,
            'companyLogo' => $companyLogo,
            'lastActivity' => $activity['lastActivity'],
            'daysInactive' => $activity['daysInactive'],
            'inactivityAlert' => $activity['inactivityAlert'],
        ]);
    }

    /**
     * Live JSON endpoint returning only numeric bureau counts and activity status.
     */
    public function live($companyName)
    {
        $companyName = urldecode($companyName);
        $admin = Admin::where('company_name', $companyName)->first();

        if (!$admin) {
            return response()->json(['error' => 'Company not found'], 404);
        }

        $stats = $this->getBureauNumericStats($companyName);
        $activity = $this->getCompanyActivityData($companyName);
        $lastActivity = $activity['lastActivity'];
        $inactivityAlert = $activity['inactivityAlert'];

        return response()->json([
            'counts' => $stats,
            'activity' => [
                'last_used' => $lastActivity ? $lastActivity->format('d M Y, h:i A') : 'No activity recorded',
                'relative' => $lastActivity ? $lastActivity->diffForHumans() : 'N/A',
                'days_inactive' => $activity['daysInactive'],
                'is_inactive' => ($activity['daysInactive'] >= BureauInactivityService::INACTIVITY_DAYS)
                    || ($inactivityAlert && $inactivityAlert->status === 'pending'),
                'alert_status' => $inactivityAlert ? $inactivityAlert->status : null,
                'response_reason' => $inactivityAlert ? $inactivityAlert->response_reason : null,
                'responded_by' => $inactivityAlert ? $inactivityAlert->responded_by : null,
                'responded_at' => ($inactivityAlert && $inactivityAlert->responded_at)
                    ? $inactivityAlert->responded_at->format('d M Y, h:i A')
                    : null,
            ],
        ]);
    }

    public function print($companyName)
    {
        $companyName = urldecode($companyName);
        $admin = Admin::where('company_name', $companyName)->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'Company not found');
        }

        $stats = $this->getBureauNumericStats($companyName);
        $companyLogo = $this->getCompanyLogoUrl($companyName, $admin);
        $activity = $this->getCompanyActivityData($companyName);

        return view('super_admin.information.print', [
            'admin' => $admin,
            'stats' => $stats,
            'companyName' => $companyName,
            'companyLogo' => $companyLogo,
            'lastActivity' => $activity['lastActivity'],
            'daysInactive' => $activity['daysInactive'],
            'inactivityAlert' => $activity['inactivityAlert'],
        ]);
    }

    public function export($companyName, $type = 'pdf')
    {
        $companyName = urldecode($companyName);
        $admin = Admin::where('company_name', $companyName)->first();
        if (!$admin) {
            return redirect()->back()->with('error', 'Company not found');
        }

        $stats = $this->getBureauNumericStats($companyName);
        $activity = $this->getCompanyActivityData($companyName);
        $baseName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $companyName . '_numeric_summary_' . date('Y-m-d'));

        if ($type === 'csv' || $type === 'excel') {
            $ext = $type === 'excel' ? 'xls' : 'csv';
            $filename = $baseName . '.' . $ext;
            $headers = [
                'Content-type'        => $type === 'excel' ? 'application/vnd.ms-excel' : 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma'              => 'no-cache',
                'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
                'Expires'             => '0',
            ];

            $rows = [
                ['Bureau Name', $companyName, 'Registered Organization'],
                ['Departments', $stats['departments'], 'Organizational Units'],
                ['Department Heads', $stats['heads'], 'Assigned Heads'],
                ['Directors', $stats['directors'], 'Bureau Directors'],
                ['Employees', $stats['employees'], 'Registered Staff'],
                ['Drivers (Total)', $stats['drivers'], $stats['drivers_available'] . ' Available / ' . $stats['drivers_busy'] . ' Busy'],
                ['Vehicles (Total)', $stats['vehicles'], $stats['vehicles_active'] . ' Active / ' . $stats['vehicles_available'] . ' Available'],
                ['Total Trips', $stats['trips'], $stats['vehicle_trips'] . ' Official Requests / ' . $stats['employee_trips'] . ' Employee Requests'],
                ['Completed Trips', $stats['trips_completed'], 'Finished Trips'],
                ['Ongoing Trips', $stats['trips_ongoing'], 'Currently Started Trips'],
                ['Scheduled / Pending Trips', $stats['trips_pending'], 'Awaiting or Scheduled Trips'],
                ['Fuel Requests', $stats['fuel_requests'], 'Total Submitted Fuel Requests'],
            ];

            $callback = function () use ($rows) {
                if (ob_get_level()) {
                    ob_end_clean();
                }
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Category', 'Total Number', 'Breakdown']);
                foreach ($rows as $row) {
                    fputcsv($file, $row);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        $pdf = \PDF::loadView('super_admin.information.pdf', [
            'admin' => $admin,
            'stats' => $stats,
            'companyName' => $companyName,
            'lastActivity' => $activity['lastActivity'],
            'daysInactive' => $activity['daysInactive'],
            'inactivityAlert' => $activity['inactivityAlert'],
        ]);

        return $pdf->download($baseName . '.pdf');
    }

    /**
     * Gather strictly numeric statistics for a single bureau (personnel, fleet, trips, fuel).
     */
    private function getBureauNumericStats(string $companyName): array
    {
        $directorIds = Director::where('company_name', $companyName)->pluck('id');
        $headIds = DepartmentHead::where('company_name', $companyName)->pluck('id');
        $employeeIds = Employee::where('company_name', $companyName)->pluck('id');
        $driverIds = Driver::where('company_name', $companyName)->pluck('id');
        $cars = $this->getCompanyCars($companyName, $directorIds);
        $carIds = $cars->pluck('id');

        $driversAvailable = Driver::where('company_name', $companyName)->where('available', true)->count();
        $driversTotal = $driverIds->count();

        $vrQuery = VehicleRequest::where(function ($q) use ($directorIds, $headIds, $driverIds, $carIds) {
            if ($directorIds->isNotEmpty()) {
                $q->orWhereIn('director_id', $directorIds);
            }
            if ($headIds->isNotEmpty()) {
                $q->orWhereIn('department_head_id', $headIds);
            }
            if ($driverIds->isNotEmpty()) {
                $q->orWhereIn('driver_id', $driverIds);
            }
            if ($carIds->isNotEmpty()) {
                $q->orWhereIn('vehicle_id', $carIds);
            }
        });

        $erQuery = EmployeeRequest::where(function ($q) use ($employeeIds, $headIds, $driverIds, $carIds) {
            if ($employeeIds->isNotEmpty()) {
                $q->orWhereIn('employee_id', $employeeIds);
            }
            if ($headIds->isNotEmpty()) {
                $q->orWhereIn('dept_head_id', $headIds);
            }
            if ($driverIds->isNotEmpty()) {
                $q->orWhereIn('driver_id', $driverIds);
            }
            if ($carIds->isNotEmpty()) {
                $q->orWhereIn('vehicle_id', $carIds);
            }
        });

        $hasVrScope = $directorIds->isNotEmpty()
            || $headIds->isNotEmpty()
            || $driverIds->isNotEmpty()
            || $carIds->isNotEmpty();

        $vrStats = $hasVrScope ? $this->countTripStatuses($vrQuery) : $this->emptyTripCounts();
        $erStats = ($employeeIds->isNotEmpty() || $headIds->isNotEmpty() || $driverIds->isNotEmpty() || $carIds->isNotEmpty())
            ? $this->countTripStatuses($erQuery)
            : $this->emptyTripCounts();

        return [
            'departments' => Department::where('company_name', $companyName)->count(),
            'heads' => $headIds->count(),
            'directors' => $directorIds->count(),
            'employees' => $employeeIds->count(),
            'drivers' => $driversTotal,
            'drivers_available' => $driversAvailable,
            'drivers_busy' => max(0, $driversTotal - $driversAvailable),
            'vehicles' => $cars->count(),
            'vehicles_active' => $cars->where('is_active', true)->count(),
            'vehicles_available' => $cars->where('is_active', true)->where('is_available', true)->count(),
            'trips' => $vrStats['total'] + $erStats['total'],
            'vehicle_trips' => $vrStats['total'],
            'employee_trips' => $erStats['total'],
            'trips_completed' => $vrStats['completed'] + $erStats['completed'],
            'trips_ongoing' => $vrStats['ongoing'] + $erStats['ongoing'],
            'trips_pending' => $vrStats['pending'] + $erStats['pending'],
            'fuel_requests' => FuelRequest::where('company_name', $companyName)->count(),
        ];
    }

    private function countTripStatuses($baseQuery): array
    {
        $total = (clone $baseQuery)->count();
        $completed = (clone $baseQuery)->where(function ($q) {
            $q->where('trip_status', 'finished')->orWhere('status', 'completed');
        })->count();
        $ongoing = (clone $baseQuery)->where('trip_status', 'started')->count();
        $pending = (clone $baseQuery)->where(function ($q) {
            $q->whereIn('trip_status', ['scheduled', 'not_started'])
                ->orWhere(function ($q2) {
                    $q2->whereNull('trip_status')->whereIn('status', ['pending', 'approved']);
                });
        })->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'ongoing' => $ongoing,
            'pending' => $pending,
        ];
    }

    private function emptyTripCounts(): array
    {
        return ['total' => 0, 'completed' => 0, 'ongoing' => 0, 'pending' => 0];
    }

    private function getCompanyActivityData(string $companyName): array
    {
        $lastActivity = BureauInactivityService::getLastActivityForCompany($companyName);
        $daysInactive = $lastActivity ? (int) $lastActivity->diffInDays(now()) : 0;
        $inactivityAlert = BureauInactivityAlert::where('company_name', $companyName)
            ->orderBy('id', 'desc')
            ->first();

        return compact('lastActivity', 'daysInactive', 'inactivityAlert');
    }

    private function getCompanyCars(string $companyName, $directorIds = null)
    {
        $directorsQuery = Director::where('company_name', $companyName);
        if ($directorIds !== null) {
            $directorsQuery->whereIn('id', $directorIds);
        }
        $assignedPlates = $directorsQuery->pluck('plate_number')->filter()->unique();

        return Car::where(function ($q) use ($companyName, $assignedPlates) {
            $q->where('company_name', $companyName);
            if ($assignedPlates->isNotEmpty()) {
                $q->orWhereIn('plate_number', $assignedPlates);
            }
        })->get();
    }

    private function getCompanyLogoUrl(string $companyName, ?Admin $admin = null): ?string
    {
        $setting = Setting::whereRaw('LOWER(company_name) = ?', [strtolower($companyName)])->first();
        if ($setting) {
            $logoFile = $setting->logo_transparent ?: $setting->logo_white;
            if ($logoFile && file_exists(public_path('uploads/Setting/' . $logoFile))) {
                return asset('uploads/Setting/' . $logoFile);
            }
        }

        $adminPhoto = $admin ? ($admin->profile_photo ?: $admin->image) : null;
        if ($adminPhoto) {
            if (Str::startsWith($adminPhoto, ['http://', 'https://'])) {
                return $adminPhoto;
            }
            if (Str::startsWith($adminPhoto, ['img/', 'assets/', 'uploads/', 'storage/'])) {
                return asset($adminPhoto);
            }
            return asset('storage/' . $adminPhoto);
        }

        return null;
    }
}
