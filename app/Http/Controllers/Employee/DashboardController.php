<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $employeeId = Auth::guard('employee')->id();

        $pending  = EmployeeRequest::where('employee_id', $employeeId)->where('status', 'pending')->count();
        $approved = EmployeeRequest::where('employee_id', $employeeId)->where('status', 'approved')->count();
        $rejected = EmployeeRequest::where('employee_id', $employeeId)->where('status', 'rejected')->count();
        $total    = EmployeeRequest::where('employee_id', $employeeId)->count();

        $query = EmployeeRequest::where('employee_id', $employeeId);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('start_location', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%");
            });
        }

        $recentRequests = $query->latest()
                            ->take(5)
                            ->get();

        // Fetch Request Trends (Last 6 Months)
        $requestTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = EmployeeRequest::where('employee_id', $employeeId)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            
            $requestTrends[] = [
                'month' => $month->format('M'),
                'count' => $count
            ];
        }

        return view('employee.dashboard', compact(
            'pending',
            'approved',
            'rejected',
            'total',
            'recentRequests',
            'requestTrends'
        ));
    }
}
