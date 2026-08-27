<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use App\Models\FuelRequest;
use App\Models\Report;
use App\Models\Setting;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::where('created_by', Auth::id())
            ->where('company_name', Auth::user()->company_name)
            ->latest()
            ->get();
            
        return view('driver.reports.list', compact('reports'));
    }

    public function create()
    {
        $company = Auth::user()->company_name;
        $departments = Employee::where('company_name', $company)
            ->distinct('department')
            ->whereNotNull('department')
            ->pluck('department');
            
        $employees = Employee::where('company_name', $company)->get();
            
        return view('driver.reports.create', compact('departments', 'employees'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
        ]);

        $driverId = Auth::guard('driver')->id();
        $company = Auth::user()->company_name;

        $query = VehicleRequest::where('driver_id', $driverId)
            ->with(['vehicle', 'employee', 'departmentHead']);

        if ($request->filled('date_from')) {
            $query->where('start_at', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('start_at', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('trip_status')) {
            $status = $request->trip_status;
            if ($status === 'completed') $status = 'finished';
            $query->where('trip_status', $status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department')) {
            $query->whereHas('employee', fn($q) => $q->where('department', $request->department));
        }

        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        $results = $query->get();
        
        $stats = [
            'total_trips' => $results->count(),
            'completed' => $results->where('trip_status', 'finished')->count(),
            'total_fuel' => FuelRequest::where('driver_id', $driverId)
                ->where('status', 'completed')
                ->when($request->date_from, fn($q) => $q->where('created_at', '>=', $request->date_from . ' 00:00:00'))
                ->when($request->date_to, fn($q) => $q->where('created_at', '<=', $request->date_to . ' 23:59:59'))
                ->sum('liters_requested'),
            'total' => $results->count(),
        ];

        $reference_no = 'REP-DRV-' . date('YmdHis');
        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

        return view('driver.reports.preview', [
            'trips'        => $results,
            'stats'        => $stats,
            'type'         => 'driver_trip_report',
            'start'        => $request->date_from,
            'end'          => $request->date_to,
            'reference_no' => $reference_no,
            'filters'      => $request->all(),
            'brandSetting' => $brandSetting
        ]);
    }

    public function store(Request $request)
    {
        $report = Report::create([
            'reference_no' => $request->reference_no,
            'report_type'  => 'driver_trip_report',
            'title'        => 'Driver Trip Report (' . $request->start_date . ' to ' . $request->end_date . ')',
            'description'  => 'Driver generated personal trip log',
            'admin_remarks'=> $request->admin_remarks,
            'filters'      => json_decode($request->filters, true) ?? [],
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted' => false,
            'created_by'   => Auth::id(),
            'company_name' => Auth::user()->company_name,
        ]);

        return redirect()->route('driver.reports.show', $report->id)->with('success', 'Report log saved successfully.');
    }

    public function show($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $brandSetting = Setting::where('company_name', $report->company_name)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('driver.reports.show_record', compact('report', 'brandSetting'));
    }
}
