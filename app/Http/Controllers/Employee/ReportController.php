<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRequest;
use App\Models\Report;
use App\Models\Setting;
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
            
        return view('employee.reports.list', compact('reports'));
    }

    public function create()
    {
        $company = Auth::user()->company_name;
        $departments = \App\Models\Employee::where('company_name', $company)
            ->distinct('department')
            ->whereNotNull('department')
            ->pluck('department');
            
        $employees = \App\Models\Employee::where('company_name', $company)->get();
            
        return view('employee.reports.create', compact('departments', 'employees'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
        ]);

        $employeeId = Auth::guard('employee')->id();
        $company = Auth::user()->company_name;

        $query = EmployeeRequest::where('employee_id', $employeeId);
            
        if ($request->filled('date_from')) {
            $query->where('start_at', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('start_at', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_name')) {
            $query->whereHas('employee', fn($q) => $q->where('name', 'like', '%' . $request->employee_name . '%'));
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
            'total' => $results->count(),
            'approved' => $results->where('status', 'approved')->count(),
            'completed' => $results->where('status', 'completed')->count(),
            'total' => $results->count(),
        ];

        $reference_no = 'REP-EMP-' . date('YmdHis');
        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

        return view('employee.reports.preview', [
            'requests'     => $results,
            'stats'        => $stats,
            'type'         => 'employee_request_report',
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
            'report_type'  => 'employee_request_report',
            'title'        => 'Employee Request Report (' . $request->start_date . ' to ' . $request->end_date . ')',
            'description'  => 'Employee generated personal request report',
            'admin_remarks'=> $request->admin_remarks,
            'filters'      => json_decode($request->filters, true) ?? [],
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted' => false,
            'created_by'   => Auth::id(),
            'company_name' => Auth::user()->company_name,
        ]);

        return redirect()->route('employee.reports.show', $report->id)->with('success', 'Report log saved successfully.');
    }

    public function show($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $brandSetting = Setting::where('company_name', $report->company_name)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('employee.reports.show_record', compact('report', 'brandSetting'));
    }
}
