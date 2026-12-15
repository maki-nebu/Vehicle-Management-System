<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\BureauInactivityAlert;
use App\Models\Log;
use App\Models\SuperAdmin;
use App\Services\BureauInactivityService;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;

        BureauInactivityService::syncAndCheck();
        $inactivityAlert = null;
        if ($company_name) {
            $inactivityAlert = BureauInactivityAlert::where('company_name', $company_name)
                ->where(function ($q) {
                    $q->where('status', 'pending')
                      ->orWhere(function ($q2) {
                          $q2->where('status', 'responded')
                             ->where('responded_at', '>=', now()->subDays(7));
                      });
                })
                ->orderBy('id', 'desc')
                ->first();
        }

        // General Administration Metrics
        $query_directors = \App\Models\Director::query();
        $query_dept_heads = \App\Models\DepartmentHead::query();
        $query_depts = \App\Models\Department::query();
        $query_employees = \App\Models\Employee::query();
        $query_complaints = \App\Models\Complaint::query();
        $query_managers = \App\Models\VehicleManager::query();

        if ($company_name) {
            $query_directors->where('company_name', $company_name);
            $query_dept_heads->where('company_name', $company_name);
            $query_depts->where('company_name', $company_name);
            $query_employees->where('company_name', $company_name);
            $query_complaints->where('company_name', $company_name);
            $query_managers->where('company_name', $company_name);
        }

        $counts = [
            'totalDirectors'      => $query_directors->count(),
            'totalDepartmentHeads'=> $query_dept_heads->count(),
            'totalDepartments'    => $query_depts->count(),
            'totalEmployees'      => $query_employees->count(),
            'totalComplaints'     => $query_complaints->where('status', 'pending')->count(),
            'totalManagers'       => $query_managers->count(),
            'resolvedComplaints'  => $query_complaints->where('status', 'resolved')->count(),
            'allComplaints'       => $query_complaints->count(),
        ];

        // Monthly Stats for Staff Growth (Last 6 Months)
        $months = [];
        $staffGrowth = [];
        $complaintVolume = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M');
            
            // Dummy logic or real count if created_at exists
            $staffCount = \App\Models\Employee::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->when($company_name, fn($q) => $q->where('company_name', $company_name))
                ->count();
            
            $compCount = \App\Models\Complaint::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->when($company_name, fn($q) => $q->where('company_name', $company_name))
                ->count();

            // To avoid empty charts during dev, if no data exists, add some small variation
            $staffGrowth[] = $staffCount;
            $complaintVolume[] = $compCount;
        }

        $resolutionRate = $counts['allComplaints'] > 0 
            ? round(($counts['resolvedComplaints'] / $counts['allComplaints']) * 100, 2) 
            : 0;

        return view('admin.dashboard', compact('counts', 'months', 'staffGrowth', 'complaintVolume', 'resolutionRate', 'inactivityAlert'));
    }

    public function respondInactivity(Request $request)
    {
        $request->validate([
            'response_reason' => 'required|string|min:5|max:2000',
        ]);

        $user = auth()->user();
        $companyName = $user->company_name ?? null;
        if (!$companyName) {
            return redirect()->back()->with('error', 'Bureau information not found.');
        }

        $alert = BureauInactivityAlert::where('company_name', $companyName)
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->first();

        if (!$alert) {
            $alert = BureauInactivityAlert::create([
                'company_name' => $companyName,
                'last_activity_at' => now(),
                'days_inactive' => BureauInactivityService::INACTIVITY_DAYS,
                'status' => 'responded',
                'notified_at' => now(),
                'response_reason' => $request->response_reason,
                'responded_by' => $user->name ?? 'Bureau Admin',
                'responded_at' => now(),
            ]);
        } else {
            $alert->update([
                'status' => 'responded',
                'response_reason' => $request->response_reason,
                'responded_by' => $user->name ?? 'Bureau Admin',
                'responded_at' => now(),
            ]);
        }

        $superAdmins = SuperAdmin::all();
        foreach ($superAdmins as $sa) {
            NotificationHelper::create(
                $sa->id,
                'App\Models\SuperAdmin',
                'bureau_inactivity_response',
                "{$companyName} ({$user->name}) submitted an inactivity reason: " . \Illuminate\Support\Str::limit($request->response_reason, 120),
                route('super_admin.information.show', $companyName),
                'Bureau Inactivity Reason Submitted',
                [
                    'alert_id' => $alert->id,
                    'company_name' => $companyName,
                    'reason' => $request->response_reason,
                ]
            );
        }

        Log::create([
            'action' => "Bureau Inactivity Reason Submitted: {$companyName}",
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.dashboard', ['company_name' => $companyName])->with('inactivity_success', 'Your inactivity reason has been submitted to Super Admin.');
    }

}
