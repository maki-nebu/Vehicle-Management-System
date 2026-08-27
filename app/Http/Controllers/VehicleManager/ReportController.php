<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use App\Models\EmployeeRequest;
use App\Models\FuelRequest;
use App\Models\Complaint;
use App\Models\Report;
use App\Models\Driver;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\Car;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:vehicle_manager,admin');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user) abort(401);
            
            // Determine guard
            $guard = Auth::guard('admin')->check() ? 'admin' : 'vehicle_manager';
            
            if ($user->hasPermissionTo('view_reports', $guard)) {
                return $next($request);
            }
            
            abort(403, 'Unauthorized. You do not have permission to view reports.');
        });
    }

    private function getDynamicData()
    {
        $guard = Auth::guard('admin')->check() ? 'admin' : 'vehicle_manager';
        return [
            'layout' => 'layouts.' . $guard,
            'routePrefix' => $guard . '.reports',
            'guard' => $guard
        ];
    }

    public function index(Request $request)
    {
        $data = $this->getDynamicData();
        $company = Auth::user()->company_name;
        $query = Report::where('company_name', $company);

        if ($request->has('reference_no') && $request->reference_no) {
            $query->where('reference_no', 'like', "%{$request->reference_no}%");
        }

        if ($request->has('report_type') && $request->report_type) {
            $query->where('report_type', $request->report_type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $reports = $query->orderBy('updated_at', 'desc')->paginate(10)->appends($request->all());

        $stats = [
            'total'      => Report::where('company_name', $company)->count(),
            'this_month' => Report::where('company_name', $company)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count(),
            'submitted'  => Report::where('company_name', $company)->where('is_submitted', true)->count(),
            'drafts'     => Report::where('company_name', $company)->where('is_submitted', false)->count(),
        ];

        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

        return view('vehicle_manager.reports.index', array_merge($data, compact('reports', 'stats', 'brandSetting')));
    }

    public function create()
    {
        $data = $this->getDynamicData();
        $company = Auth::user()->company_name;
        
        $departments = DepartmentHead::where('company_name', $company)
            ->distinct('department')
            ->whereNotNull('department')
            ->pluck('department');
            
        $vehicles  = Car::where('company_name', $company)->get();
        $drivers   = Driver::where('company_name', $company)->get();
        $employees = Employee::where('company_name', $company)->get();
        $departmentHeads = DepartmentHead::where('company_name', $company)->get();
        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('vehicle_manager.reports.create', array_merge($data, compact('departments', 'vehicles', 'drivers', 'employees', 'departmentHeads', 'brandSetting')));
    }

    public function generate(Request $request)
    {
        $data = $this->getDynamicData();
        $request->validate([
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
        ]);

        try {
            $company = Auth::user()->company_name;
            $type    = $request->report_type;
            $start   = $request->start_date;
            $end     = $request->end_date;
            $results = collect();
            $stats   = [];

            switch ($type) {
                case 'vehicle_allocation':
                case 'vehicle_request':
                    $query = EmployeeRequest::with(['departmentHead', 'vehicle', 'employee', 'driver'])
                        ->whereHas('employee', function($q) use ($company) {
                            $q->where('company_name', $company);
                        });
                    
                    if ($request->filled('start_date')) {
                        $query->where('start_at', '>=', $request->start_date . ' 00:00:00');
                    }
                    if ($request->filled('end_date')) {
                        $query->where('start_at', '<=', $request->end_date . ' 23:59:59');
                    }
                    
                    if ($request->filled('department')) {
                        $query->whereHas('employee', fn($q) => $q->where('department', $request->department));
                    }
                    if ($request->filled('status')) {
                        $query->where('status', $request->status);
                    }
                    if ($request->filled('priority')) {
                        $query->where('priority', $request->priority);
                    }
                    if ($request->filled('car_id')) {
                        $query->where('vehicle_id', $request->car_id);
                    }
                    if ($request->filled('driver_id')) {
                        $query->where('driver_id', $request->driver_id);
                    }
                    if ($request->filled('employee_id')) {
                        $query->where('employee_id', $request->employee_id);
                    }
                    if ($request->filled('department_head_id')) {
                        $query->where('dept_head_id', $request->department_head_id);
                    }
                    if ($request->filled('employee_name')) {
                        $query->whereHas('employee', fn($q) => $q->where('name', 'like', '%' . $request->employee_name . '%'));
                    }
                    
                    $results = $query->get();
                    $stats = [
                        'total_requests' => $results->count(),
                        'approved'       => $results->where('status', 'approved')->count(),
                        'completed'      => $results->where('status', 'completed')->count(),
                        'rejected'       => $results->where('status', 'rejected')->count(),
                        'pending'        => $results->where('status', 'pending')->count(),
                    ];
                    // Alias for generic total used in view
                    $stats['total'] = $stats['total_requests'];
                    break;

                case 'driver_assignment':
                    $query = EmployeeRequest::with(['driver', 'vehicle', 'employee', 'departmentHead'])
                        ->whereNotNull('driver_id')
                        ->whereHas('driver', function($q) use ($company) {
                            $q->where('company_name', $company);
                        });

                    if ($request->filled('start_date')) {
                        $query->where('start_at', '>=', $request->start_date . ' 00:00:00');
                    }
                    if ($request->filled('end_date')) {
                        $query->where('start_at', '<=', $request->end_date . ' 23:59:59');
                    }

                    if ($request->filled('driver_id')) {
                        $query->where('driver_id', $request->driver_id);
                    }
                    if ($request->filled('car_id')) {
                        $query->where('vehicle_id', $request->car_id);
                    }

                    $results = $query->get();
                    $stats = [
                        'total_assignments' => $results->count(),
                        'unique_drivers'    => $results->pluck('driver_id')->unique()->count(),
                        'unique_vehicles'   => $results->pluck('vehicle_id')->unique()->count(),
                    ];
                    // Alias for generic total used in view
                    $stats['total'] = $stats['total_assignments'];
                    break;

                case 'fuel_consumption':
                    $query = FuelRequest::with(['driver', 'car', 'vehicleRequest'])
                        ->whereHas('car', function($q) use ($company) {
                            $q->where('company_name', $company);
                        });
                    
                    if ($request->filled('start_date')) {
                        $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
                    }
                    if ($request->filled('end_date')) {
                        $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
                    }
                    
                    if ($request->filled('car_id')) {
                        $query->where('car_id', $request->car_id);
                    }
                    if ($request->filled('driver_id')) {
                        $query->where('driver_id', $request->driver_id);
                    }
                    
                    $results = $query->get();
                    $stats = [
                        'total_requests' => $results->count(),
                        'total_liters'   => number_format($results->sum('liters_given'), 2),
                        'avg_liters'     => $results->count() > 0 ? round($results->avg('liters_given'), 2) : 0,
                        'estimated_cost' => number_format($results->sum('liters_given') * 78.5, 2),
                    ];
                    // Alias for generic total used in view
                    $stats['total'] = $stats['total_requests'];
                    break;

                case 'complaints':
                    $query = Complaint::with(['complainer'])
                        ->where('company_name', $company);

                    if ($request->filled('start_date')) {
                        $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
                    }
                    if ($request->filled('end_date')) {
                        $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
                    }
                    
                    if ($request->filled('status')) {
                        $query->where('status', $request->status);
                    }
                    if ($request->filled('priority')) {
                        $query->where('priority', $request->priority);
                    }
                    
                    $results = $query->get();
                    $stats = [
                        'total_complaints' => $results->count(),
                        'resolved'         => $results->where('status', 'resolved')->count(),
                        'pending'          => $results->where('status', 'pending')->count(),
                    ];
                    // Alias for generic total used in view
                    $stats['total'] = $stats['total_complaints'];
                    break;

                case 'overall_summary':
                    $stats = [
                        'vehicle_requests' => 0,
                        'fuel_liters'      => 0,
                        'complaints'       => 0,
                        'active_vehicles'  => 0,
                        'total_drivers'    => 0,
                        'total_employees'  => 0,
                    ];
                    
                    $empReqQuery = EmployeeRequest::whereHas('employee', fn($q) => $q->where('company_name', $company));
                    if ($request->filled('start_date')) $empReqQuery->where('start_at', '>=', $request->start_date . ' 00:00:00');
                    if ($request->filled('end_date'))   $empReqQuery->where('start_at', '<=', $request->end_date . ' 23:59:59');
                    $empReqCount = $empReqQuery->count();
                        
                    $deptReqQuery = VehicleRequest::whereHas('departmentHead', fn($q) => $q->where('company_name', $company));
                    if ($request->filled('start_date')) $deptReqQuery->where('start_at', '>=', $request->start_date . ' 00:00:00');
                    if ($request->filled('end_date'))   $deptReqQuery->where('start_at', '<=', $request->end_date . ' 23:59:59');
                    $deptReqCount = $deptReqQuery->count();
                        
                    $stats['vehicle_requests'] = $empReqCount + $deptReqCount;
                    
                    $fuelQuery = FuelRequest::whereHas('car', fn($q) => $q->where('company_name', $company));
                    if ($request->filled('start_date')) $fuelQuery->where('created_at', '>=', $request->start_date . ' 00:00:00');
                    if ($request->filled('end_date'))   $fuelQuery->where('created_at', '<=', $request->end_date . ' 23:59:59');
                    $stats['fuel_liters'] = $fuelQuery->sum('liters_given');
                        
                    $complaintQuery = Complaint::where('company_name', $company);
                    if ($request->filled('start_date')) $complaintQuery->where('created_at', '>=', $request->start_date . ' 00:00:00');
                    if ($request->filled('end_date'))   $complaintQuery->where('created_at', '<=', $request->end_date . ' 23:59:59');
                    $stats['complaints'] = $complaintQuery->count();
                        
                    $stats['active_vehicles'] = Car::where('company_name', $company)->where('is_active', true)->count();
                    $stats['total_drivers']   = Driver::where('company_name', $company)->count();
                    $stats['total_employees'] = Employee::where('company_name', $company)->count();
                    break;
            }

            $reference_no = 'REP-' . strtoupper(substr($type, 0, 3)) . '-' . date('YmdHis');
            $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

            return view('vehicle_manager.reports.preview', array_merge($data, [
                'results'      => $results,
                'stats'        => $stats,
                'type'         => $type,
                'start'        => $start,
                'end'          => $end,
                'reference_no' => $reference_no,
                'filters'      => $request->all(),
                'brandSetting' => $brandSetting
            ]));
        } catch (\Throwable $e) {
            return back()->with('error', 'Critical System Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine())->withInput();
        }
    }

    public function store(Request $request)
    {
        $data = $this->getDynamicData();
        $report = Report::create([
            'reference_no' => $request->reference_no,
            'report_type'  => $request->report_type,
            'title'        => ucwords(str_replace('_', ' ', $request->report_type)) . ' (' . $request->start_date . ' to ' . $request->end_date . ')',
            'description'  => 'System generated report for ' . $request->report_type . ' from ' . $request->start_date . ' to ' . $request->end_date,
            'admin_remarks'=> $request->admin_remarks,
            // Store filters and stats as JSON strings (longtext columns)
            'filters'      => json_decode($request->filters, true) ?? [],
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted'=> false,
            'reply'        => null,
            'super_admin_file'=> null,
            'replied_at'   => null,
            'file_path'    => null,
            'created_by'   => Auth::id(),
            'admin_id'     => null,
            'company_name' => Auth::user()->company_name ?? 'ITDB',
        ]);

        return redirect()->route($data['routePrefix'] . '.show', $report->id)->with('success', 'Report record saved successfully.');
    }

    public function show($id)
    {
        $data = $this->getDynamicData();
        $report = Report::findOrFail($id);
        
        // Mark reply as read if it exists and hasn't been read
        if ($report->reply && !$report->reply_read) {
            $report->update(['reply_read' => true]);
        }

        $brandSetting = Setting::where('company_name', $report->company_name)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('vehicle_manager.reports.show_record', array_merge($data, compact('report', 'brandSetting')));
    }

    public function submit($id)
    {
        $report = Report::findOrFail($id);
        $report->update([
            'is_submitted' => true,
            'admin_id' => Auth::id()
        ]);
        
        // Notify Super Admin
        $superAdmin = \App\Models\SuperAdmin::first();
        if ($superAdmin) {
            \App\Helpers\NotificationHelper::create(
                $superAdmin->id,
                'App\Models\SuperAdmin',
                'report_submitted',
                "New report submitted from " . ($report->company_name ?? 'Bureau'),
                route('super_admin.reports.show', $report->company_name)
            );
        }
        
        return back()->with('success', 'Report has been formally submitted to Super Admin.');
    }

    public function export(Request $request)
    {
        $id = $request->id;
        $report = Report::findOrFail($id);
        
        $filename = "Bureau_Report_" . $report->reference_no . ".csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use($report) {
            $file = fopen('php://output', 'w');
            
            // Section 1: Header
            fputcsv($file, [strtoupper($report->company_name)]);
            fputcsv($file, ["Bureau of Transport & Communication"]);
            fputcsv($file, ["REPORT: " . strtoupper(str_replace('_', ' ', $report->report_type))]);
            fputcsv($file, ["Reference No: " . $report->reference_no]);
            fputcsv($file, ["Period: " . ($report->filters['start_date'] ?? 'N/A') . " to " . ($report->filters['end_date'] ?? 'N/A')]);
            fputcsv($file, []); // Spacer

            // Section 2: Executive Summary
            fputcsv($file, ["EXECUTIVE SUMMARY"]);
            $statsData = $report->stats;
            if (is_string($statsData)) {
                $statsData = json_decode($statsData, true);
            }

            if (is_array($statsData)) {
                foreach ($statsData as $label => $value) {
                    fputcsv($file, [ucwords(str_replace('_', ' ', $label)), $value]);
                }
            }
            fputcsv($file, []); // Spacer

            // Section 3: Admin Remarks
            fputcsv($file, ["ADMIN REMARKS"]);
            fputcsv($file, [$report->admin_remarks ?: 'No remarks provided.']);
            fputcsv($file, []); // Spacer

            // Section 4: Audit Info
            fputcsv($file, ["AUDIT INFORMATION"]);
            fputcsv($file, ["Generated By", $report->created_by]);
            fputcsv($file, ["Created At", $report->created_at->format('Y-m-d H:i:s')]);
            fputcsv($file, ["System Authenticated", "YES"]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function downloadAttachment($id)
    {
        $report = Report::findOrFail($id);

        if (!$report->super_admin_file) {
            return back()->with('error', 'No attachment found for this report.');
        }

        if (!Storage::disk('public')->exists($report->super_admin_file)) {
            return back()->with('error', 'The file does not exist on the server.');
        }

        return Storage::disk('public')->download($report->super_admin_file);
    }
}

