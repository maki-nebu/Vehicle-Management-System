<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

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

        return view('admin.dashboard', compact('counts', 'months', 'staffGrowth', 'complaintVolume', 'resolutionRate'));
    }

}
