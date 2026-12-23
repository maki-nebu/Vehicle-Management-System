<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;

class VehicleManagerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:vehicle_manager');
    }

    public function index()
    {
        $manager = Auth::guard('vehicle_manager')->user();
        $company_name = $manager->company_name ?? null;

        // Base queries with company filter
        $vReq = \App\Models\VehicleRequest::query();
        $eReq = \App\Models\EmployeeRequest::query();
        $driver = \App\Models\Driver::query();
        $car = \App\Models\Car::query();
        $fuel = \App\Models\FuelRequest::query();
        $fuelCard = \App\Models\FuelCardPickup::query();

        if ($company_name) {
            $vReq->whereHas('departmentHead', function($q) use ($company_name) { $q->where('company_name', $company_name); });
            $eReq->whereHas('employee', function($q) use ($company_name) { $q->where('company_name', $company_name); });
            $driver->where('company_name', $company_name);
            $car->where('company_name', $company_name);
            $fuel->where('company_name', $company_name);
            $fuelCard->where('company_name', $company_name);
        }

        // Vehicle Management Metrics
        $counts = [
            'activeTrips'       => (clone $vReq)->where('status', 'approved')->whereNull('trip_end_time')->count() + 
                                   (clone $eReq)->where('status', 'approved')->whereNull('trip_end_time')->count(),
            'totalDrivers'      => (clone $driver)->count(),
            'availableDrivers'  => (clone $driver)->where('available', 1)->count(),
            'totalVehicles'     => (clone $car)->count(),
            'availableVehicles' => (clone $car)->where('is_available', 1)->count(),
            'fuelRequests'      => (clone $fuel)->where('status', 'pending')->count(),
            'fuelCardRequests'  => (clone $fuelCard)->where('status', 'pending')->count(),
            'completedTrips'    => (clone $vReq)->where('status', 'completed')->count() +
                                   (clone $eReq)->where('status', 'completed')->count(),
        ];

        // Detailed Status Breakdown for Charts
        $counts['vehicle_pending'] = (clone $vReq)->where('status', 'pending')->count();
        $counts['vehicle_approved'] = (clone $vReq)->where('status', 'approved')->count();
        $counts['employee_pending'] = (clone $eReq)->where('status', 'pending')->count();
        $counts['employee_approved'] = (clone $eReq)->where('status', 'approved')->count();
        $counts['total_completed'] = $counts['completedTrips'];

        $settings = Setting::where('company_name', $manager->company_name)->first();
        
        return view('vehicle_manager.dashboard', compact('manager', 'settings', 'counts'));
    }

    public function missionControl()
    {
        $manager = Auth::guard('vehicle_manager')->user();
        $company_name = $manager->company_name ?? null;

        $cars = \App\Models\Car::where('company_name', $company_name)
            ->where('is_active', 1)
            ->get();

        $activeTrips = \App\Models\VehicleRequest::where('status', 'approved')
            ->whereNull('trip_end_time')
            ->whereNotNull('trip_start_time')
            ->with(['driver', 'vehicle'])
            ->get();

        return view('vehicle_manager.mission_control', compact('manager', 'cars', 'activeTrips'));
    }

    public function profile()
    {
        $manager = Auth::guard('vehicle_manager')->user();
        return view('vehicle_manager.profile', compact('manager'));
    }

    public function updateProfile(Request $request)
    {
        $manager = Auth::guard('vehicle_manager')->user();

        $request->validate([
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $changesMade = false;

        if ($request->filled('password')) {
            $manager->password = bcrypt($request->password);
            $changesMade = true;
        }

        if ($changesMade) {
            $manager->save();
            return redirect()->back()->with('success', 'Profile updated successfully!');
        }

        return redirect()->back()->with('success', 'No changes made.');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $manager = Auth::guard('vehicle_manager')->user();
        $manager->update([
            'security_question' => $request->security_question,
            'security_answer' => Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }

    public function available(Request $request)
    {
        $manager = Auth::guard('vehicle_manager')->user();
        $company_name = $manager->company_name ?? null;

        // Fetch available cars with filters
        $carsQuery = \App\Models\Car::query();
        if ($company_name) {
            $carsQuery->where('company_name', $company_name);
        }
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $carsQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('car_code', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('type')) {
            $carsQuery->where('type', $request->type);
        }
        
        $availableCars = $carsQuery->where('is_available', 1)
            ->where('is_active', 1)
            ->get();

        // Fetch available drivers
        $driversQuery = \App\Models\Driver::query();
        if ($company_name) {
            $driversQuery->where('company_name', $company_name);
        }
        
        if ($request->filled('driver_search')) {
            $driversQuery->where('name', 'like', "%{$request->driver_search}%");
        }
        
        $availableDrivers = $driversQuery->where('available', 1)->get();

        return view('vehicle_manager.available.index', compact('availableCars', 'availableDrivers'));
    }

    public function exportAvailable($type)
    {
        $manager = Auth::guard('vehicle_manager')->user();
        $company_name = $manager->company_name ?? null;

        // Fetch available cars
        $carsQuery = \App\Models\Car::query();
        if ($company_name) {
            $carsQuery->where('company_name', $company_name);
        }
        $availableCars = $carsQuery->where('is_available', 1)->where('is_active', 1)->get();

        // Fetch available drivers
        $driversQuery = \App\Models\Driver::query();
        if ($company_name) {
            $driversQuery->where('company_name', $company_name);
        }
        $availableDrivers = $driversQuery->where('available', 1)->get();

        if ($type === 'pdf') {
            $pdf = \PDF::loadView('vehicle_manager.available.pdf', compact('availableCars', 'availableDrivers', 'company_name'));
            return $pdf->download('available-resources-' . date('Y-m-d') . '.pdf');
        } elseif ($type === 'excel') {
            return \Excel::download(new \App\Exports\AvailableResourcesExport($availableCars, $availableDrivers), 'available-resources-' . date('Y-m-d') . '.xlsx');
        }

        return redirect()->back()->with('error', 'Invalid export type');
    }

    public function liveLocations()
    {
        $manager = Auth::guard('vehicle_manager')->user();
        $company_name = $manager->company_name ?? null;

        // Active vehicle trips
        $activeVTrips = \App\Models\VehicleRequest::where('status', 'approved')
            ->where('trip_status', 'started')
            ->with(['vehicle', 'driver'])
            ->get();
            
        // Active employee trips
        $activeETrips = \App\Models\EmployeeRequest::where('status', 'approved')
            ->where('trip_status', 'started')
            ->with(['vehicle', 'driver'])
            ->get();

        $allActive = $activeVTrips->concat($activeETrips);
        $response = collect();

        foreach ($allActive as $trip) {
            // Skip if no vehicle or driver
            if (!$trip->vehicle || !$trip->driver) {
                continue;
            }
            
            // Try to get location with trip ID first (preferred)
            $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                        ->where('vehicle_request_id', $trip->id)
                        ->orderBy('created_at', 'desc')
                        ->first();
            
            // If no location found with trip ID, get the driver's latest location (fallback)
            // This handles cases where mobile app doesn't send trip ID
            if (!$loc) {
                $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                            ->orderBy('created_at', 'desc')
                            ->first();
            }
            
            // Include location if found (show last known position)
            if ($loc) {
                $isVehicle = $trip instanceof \App\Models\VehicleRequest;
                $jobId = ($isVehicle ? 'v_' : 'e_') . $trip->id;

                $response->push([
                    'id' => $loc->id,
                    'vehicle_request_id' => $jobId,
                    'latitude' => $loc->latitude,
                    'longitude' => $loc->longitude,
                    'plate_number' => $trip->vehicle->plate_number ?? 'N/A',
                    'vehicle_type' => $trip->vehicle->type ?? 'Vehicle',
                    'driver_name' => $trip->driver->name ?? 'N/A',
                    'health_score' => $trip->vehicle->health_score ?? 100,
                    'ai_status' => $trip->vehicle->ai_status ?? 'optimal',
                    'last_update' => $loc->created_at->diffForHumans()
                ]);
            }
        }

        return response()->json($response->values());
    }
}
