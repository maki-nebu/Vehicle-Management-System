<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use App\Models\Report;
use App\Models\Setting;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\NotificationManager;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::where('created_by', Auth::id())
            ->where('company_name', Auth::user()->company_name)
            ->latest()
            ->get();
            
        return view('director.reports.index', compact('reports'));
    }

    public function create()
    {
        $company = Auth::user()->company_name;
        $departments = Employee::where('company_name', $company)
            ->distinct('department')
            ->whereNotNull('department')
            ->pluck('department');
            
        $vehicles = \App\Models\Car::where('company_name', $company)->get();
        $drivers = \App\Models\Driver::where('company_name', $company)->get();
        $employees = Employee::where('company_name', $company)->get();
        
        return view('director.reports.create', compact('departments', 'vehicles', 'drivers', 'employees'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
        ]);

        $directorId = Auth::guard('director')->id();
        $company = Auth::user()->company_name;

        $query = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver']);

        if ($request->filled('date_from')) {
            $query->where('start_at', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('start_at', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $query->whereHas('employee', fn($q) => $q->where('department', $request->department));
        }

        if ($request->filled('employee_name')) {
            $query->whereHas('employee', fn($q) => $q->where('name', 'like', '%' . $request->employee_name . '%'));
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

        $results = $query->get();
        
        $stats = [
            'total_assignments' => $results->count(),
            'total_completed'   => $results->where('status', 'completed')->count(),
            'total_accepted'    => $results->where('director_accepted', true)->count(),
            'total_pending'     => $results->where('director_accepted', false)->count(),
            'total'             => $results->count(),
        ];

        $reference_no = 'REP-DIR-' . date('YmdHis');
        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

        return view('director.reports.preview', [
            'results'      => $results,
            'stats'        => $stats,
            'type'         => 'director_assignment',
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
            'report_type'  => 'director_assignment',
            'title'        => 'Director Assignment Report (' . $request->start_date . ' to ' . $request->end_date . ')',
            'description'  => 'Director generated assignment report',
            'admin_remarks'=> $request->admin_remarks,
            'filters'      => json_decode($request->filters, true) ?? [],
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted' => false,
            'created_by'   => Auth::id(),
            'company_name' => Auth::user()->company_name,
        ]);

        return redirect()->route('director.reports.show', $report->id)->with('success', 'Report record saved successfully.');
    }

    public function show($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $brandSetting = Setting::where('company_name', $report->company_name)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('director.reports.show_record', compact('report', 'brandSetting'));
    }

    public function submit($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $report->update(['is_submitted' => true]);
        
        // Create notification for super admins about new report submission
        NotificationManager::createReportNotification($report);
        
        return back()->with('success', 'Report submitted to Super Admin successfully.');
    }
}
