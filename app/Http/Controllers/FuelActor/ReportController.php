<?php

namespace App\Http\Controllers\FuelActor;

use App\Http\Controllers\Controller;
use App\Models\FuelRequest;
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
            
        return view('fuel_actor.reports.list', compact('reports'));
    }

    public function create()
    {
        $company = Auth::user()->company_name;
        $vehicles = \App\Models\Car::where('company_name', $company)->get();
        $drivers = \App\Models\Driver::where('company_name', $company)->get();
        $employees = \App\Models\Employee::where('company_name', $company)->get();
        
        return view('fuel_actor.reports.create', compact('vehicles', 'drivers', 'employees'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
        ]);

        $fuelActorId = Auth::guard('fuel_actor')->id();
        $company = Auth::user()->company_name;

        $query = FuelRequest::where('fuel_actor_id', $fuelActorId)
            ->with(['driver', 'car']);

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from . ' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        if ($request->filled('car_id')) {
            $query->where('car_id', $request->car_id);
        }

        if ($request->filled('employee_id')) {
            $query->whereHas('vehicleRequest', fn($q) => $q->where('employee_id', $request->employee_id));
        }

        $results = $query->get();
        
        $stats = [
            'total' => $results->count(),
            'pending' => $results->where('status', 'pending')->count(),
            'accepted' => $results->where('status', 'accepted')->count(),
            'completed' => $results->where('status', 'completed')->count(),
        ];

        $reference_no = 'REP-FUEL-' . date('YmdHis');
        $brandSetting = Setting::where('company_name', $company)->first() ?? Setting::whereNull('company_name')->first();

        return view('fuel_actor.reports.preview', [
            'results'      => $results,
            'stats'        => $stats,
            'type'         => 'fuel_consumption',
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
            'report_type'  => 'fuel_consumption',
            'title'        => 'Fuel Consumption Report (' . $request->start_date . ' to ' . $request->end_date . ')',
            'description'  => 'Fuel Actor generated fuel report',
            'admin_remarks'=> $request->admin_remarks,
            'filters'      => json_decode($request->filters, true) ?? [],
            'stats'        => json_decode($request->stats, true) ?? [],
            'is_submitted' => false,
            'created_by'   => Auth::id(),
            'company_name' => Auth::user()->company_name,
        ]);

        return redirect()->route('fuel.reports.show', $report->id)->with('success', 'Report record saved successfully.');
    }

    public function show($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $brandSetting = Setting::where('company_name', $report->company_name)->first() ?? Setting::whereNull('company_name')->first();
        
        return view('fuel_actor.reports.show_record', compact('report', 'brandSetting'));
    }

    public function submit($id)
    {
        $report = Report::where('id', $id)->where('created_by', Auth::id())->firstOrFail();
        $report->update(['is_submitted' => true]);
        
        return back()->with('success', 'Report submitted successfully.');
    }
}
