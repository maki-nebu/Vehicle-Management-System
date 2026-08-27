<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\FuelRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FuelRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_fuel_requests,vehicle_manager');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $company_name = $user->company_name;

        $query = FuelRequest::with(['driver', 'car', 'fuelActorEmployee'])
            ->where('company_name', $company_name)
            ->latest();

        // Filters
        if ($request->filled('driver')) {
            $query->whereHas('driver', fn($q) => $q->where('name', 'like', "%{$request->driver}%"));
        }
        if ($request->filled('car')) {
            $query->whereHas('car', fn($q) => $q->where('plate_number', 'like', "%{$request->car}%"));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $fuel_requests = $query->paginate(15)->appends($request->except('page'));

        $fuel_managers = Employee::where('company_name', $company_name)
            ->where('is_fuel_manager', true)
            ->get();
        
        return view('vehicle_manager.fuel_request.index', compact('fuel_requests', 'fuel_managers'));
    }

    public function create()
    {
        return redirect()->route('vehicle_manager.fuel_request.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('vehicle_manager.fuel_request.index');
    }

    public function show($id)
    {
        $fuel_request = FuelRequest::with(['driver', 'car', 'fuelActorEmployee'])
            ->where('company_name', Auth::user()->company_name)
            ->findOrFail($id);
            
        return response()->json($fuel_request);
    }

    /**
     * Download Fuel Request details as PDF
     */
    public function downloadPdf($id)
    {
        $fuel_request = FuelRequest::with(['driver', 'car', 'fuelActorEmployee', 'approver'])
            ->where('company_name', Auth::user()->company_name)
            ->findOrFail($id);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vehicle_manager.fuel_request.pdf', compact('fuel_request'));
            return $pdf->download('fuel_request_' . $fuel_request->id . '.pdf');
        }

        return redirect()->back()->with('error', 'PDF library is missing.');
    }

    public function edit($id)
    {
        return redirect()->route('vehicle_manager.fuel_request.index');
    }


    public function update(Request $request, $id = null)
    {
        // Robust ID retrieval
        $fuelId = $id ?: $request->input('id') ?: $request->input('fuel_id');
        
        if (!$fuelId) {
            return back()->with('error', 'Unable to identify the fuel request. Please refresh and try again.');
        }

        $fuel_request = FuelRequest::where('company_name', Auth::user()->company_name)
            ->findOrFail($fuelId);

        if ($request->status === 'approved') {
            $request->validate([
                'fuel_actor_employee_id' => 'required|exists:employees,id',
            ]);

            $fuel_request->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'assigned_by' => Auth::id(),
                'fuel_actor_employee_id' => $request->fuel_actor_employee_id,
                'approved_date' => now(),
            ]);

            // Detailed notification for Driver
            $fuelActor = $fuel_request->fuelActorEmployee;
            $driverData = [
                'fuel_actor_name' => $fuelActor->name ?? 'N/A',
                'fuel_actor_phone' => $fuelActor->phone ?? 'N/A',
                'fuel_actor_photo' => $fuelActor->profile_photo ? asset('uploads/Employee/' . $fuelActor->profile_photo) : null
            ];
            $this->notifyDriver($fuel_request, 'approved', "Fuel actor has been assigned.", "Fuel Approved", $driverData);

            // Detailed notification for Fuel Actor
            $actorData = [
                'driver_name' => $fuel_request->driver->name ?? 'N/A',
                'driver_phone' => $fuel_request->driver->phone ?? 'N/A',
                'driver_photo' => $fuel_request->driver->profile_photo ? asset('uploads/Driver/' . $fuel_request->driver->profile_photo) : null,
                'car_type' => $fuel_request->car->type ?? 'N/A',
                'car_name' => $fuel_request->car->name ?? 'N/A',
                'fuel_type' => $fuel_request->car->fuel_type ?? 'N/A'
            ];
            try {
                $notif = \App\Helpers\NotificationHelper::create(
                    $request->fuel_actor_employee_id,
                    'App\Models\Employee',
                    'fuel_task_assigned',
                    "You have a new fuel request.",
                    route('employee.fuel.assignments'),
                    'Fuel Request Assigned',
                    $actorData
                );
                // Create link for Fuel Actor (Employee)
                \App\Models\NotificationLink::create([
                    'notification_id' => $notif->id,
                    'action' => 'fuel_assignment',
                    'receiver_role' => 'employee',
                    'fuel_request_id' => $fuel_request->id,
                    'route_name' => 'employee.fuel.assignments'
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to notify fuel actor: " . $e->getMessage());
            }

            $msg = 'Fuel request assigned and approved successfully.';

        } elseif ($request->status === 'rejected') {
            $request->validate([
                'rejection_reason' => 'required|string|max:500',
            ]);

            $fuel_request->update([
                'status' => 'rejected',
                'approved_by' => Auth::id(),
                'rejection_reason' => $request->rejection_reason,
            ]);

            $this->notifyDriver($fuel_request, 'rejected', "Fuel Request Rejected: " . $request->rejection_reason);
            $msg = 'Fuel request has been rejected.';
        } else {
            return back()->with('error', 'Invalid status update requested.');
        }

        return redirect()->route('vehicle_manager.fuel_request.index')->with('success', $msg);
    }

    public function destroy($id)
    {
        $fuel_request = FuelRequest::where('company_name', Auth::user()->company_name)
            ->findOrFail($id);
            
        $fuel_request->delete();
        return back()->with('success', 'Fuel request deleted successfully.');
    }

    private function notifyDriver($request, $type, $message, $title = null, $data = null)
    {
        try {
            $notif = \App\Helpers\NotificationHelper::create(
                $request->driver_id,
                'App\Models\Driver',
                'fuel_' . $type,
                $message,
                route('driver.fuel.index'),
                $title,
                $data
            );
            \App\Models\NotificationLink::create([
                'notification_id' => $notif->id,
                'action' => 'fuel_' . $type,
                'receiver_role' => 'driver',
                'fuel_request_id' => $request->id,
                'route_name' => 'driver.fuel.index'
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to notify driver: " . $e->getMessage());
        }
    }
}
