<?php
namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StatusController extends Controller
{
    public function __construct()
    {
        // Explicitly check for permission on 'vehicle_manager' guard
        $this->middleware('permission:view_trip_status,vehicle_manager');
    }

    /**
     * Display a listing of active and recent trips.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;

        // --- 1. Fetch Active Trips ---
        $activeVehiclesQuery = VehicleRequest::with(['driver', 'vehicle', 'employee', 'departmentHead'])
            ->where('status', 'approved')
            ->where('trip_status', 'started');

        $activeEmployeesQuery = \App\Models\EmployeeRequest::with(['driver', 'vehicle', 'employee'])
            ->where('status', 'approved')
            ->where('trip_status', 'started');

        if ($company_name) {
            $activeVehiclesQuery->whereHas('departmentHead', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
            $activeEmployeesQuery->whereHas('employee', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
        }

        // Apply shared filters
        if ($request->filled('driver')) {
            $activeVehiclesQuery->whereHas('driver', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->driver}%");
            });
            $activeEmployeesQuery->whereHas('driver', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->driver}%");
            });
        }

        if ($request->filled('car')) {
            $activeVehiclesQuery->whereHas('vehicle', function($q) use ($request) {
                $q->where('plate_number', 'like', "%{$request->car}%");
            });
            $activeEmployeesQuery->whereHas('vehicle', function($q) use ($request) {
                $q->where('plate_number', 'like', "%{$request->car}%");
            });
        }

        $activeVehicles = $activeVehiclesQuery->get();
        $activeEmployees = $activeEmployeesQuery->get();
        $activeTrips = $activeVehicles->concat($activeEmployees)->sortByDesc('created_at');

        // --- AUTO-SYNC AVAILABILITY ---
        // 1. Reset everyone to Available (within company context)
        $driverResetQuery = \App\Models\Driver::query();
        $carResetQuery = \App\Models\Car::query();
        if ($company_name) {
            $driverResetQuery->where('company_name', $company_name);
            $carResetQuery->where('company_name', $company_name);
        }
        $driverResetQuery->update(['available' => 1]);
        $carResetQuery->update(['is_available' => 1]);

        // 2. Get Busy IDs (Only those CURRENTLY started)
        $busyDriverIdsQuery1 = VehicleRequest::where('status', 'approved')->where('trip_status', 'started')->whereNull('trip_end_time');
        $busyDriverIdsQuery2 = \App\Models\EmployeeRequest::where('status', 'approved')->where('trip_status', 'started')->whereNull('trip_end_time');
        $busyCarIdsQuery1 = VehicleRequest::where('status', 'approved')->where('trip_status', 'started')->whereNull('trip_end_time');
        $busyCarIdsQuery2 = \App\Models\EmployeeRequest::where('status', 'approved')->where('trip_status', 'started')->whereNull('trip_end_time');

        if ($company_name) {
            $busyDriverIdsQuery1->whereHas('departmentHead', function($q) use ($company_name) { $q->where('company_name', $company_name); });
            $busyDriverIdsQuery2->whereHas('employee', function($q) use ($company_name) { $q->where('company_name', $company_name); });
            $busyCarIdsQuery1->whereHas('departmentHead', function($q) use ($company_name) { $q->where('company_name', $company_name); });
            $busyCarIdsQuery2->whereHas('employee', function($q) use ($company_name) { $q->where('company_name', $company_name); });
        }

        $busyDriverIds = $busyDriverIdsQuery1->pluck('driver_id')
            ->concat($busyDriverIdsQuery2->pluck('driver_id'))
            ->filter()->unique();
            
        $busyCarIds = $busyCarIdsQuery1->pluck('vehicle_id')
            ->concat($busyCarIdsQuery2->pluck('vehicle_id'))
            ->filter()->unique();

        if($busyDriverIds->isNotEmpty()) \App\Models\Driver::whereIn('id', $busyDriverIds)->update(['available' => 0]);
        if($busyCarIds->isNotEmpty()) \App\Models\Car::whereIn('id', $busyCarIds)->update(['is_available' => 0]);

        // --- 2. Fetch Recent Completed Trips ---
        $oneWeekAgo = Carbon::now()->subDays(7);
        $completedVehiclesQuery = VehicleRequest::with(['driver', 'vehicle', 'employee', 'departmentHead'])
            ->where('status', 'completed')
            ->where('updated_at', '>=', $oneWeekAgo);

        $completedEmployeesQuery = \App\Models\EmployeeRequest::with(['driver', 'vehicle', 'employee'])
            ->where('status', 'completed')
            ->where('updated_at', '>=', $oneWeekAgo);

        if ($company_name) {
            $completedVehiclesQuery->whereHas('departmentHead', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
            $completedEmployeesQuery->whereHas('employee', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
        }

        // Apply shared filters for completed trips
        if ($request->filled('driver')) {
            $completedVehiclesQuery->whereHas('driver', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->driver}%");
            });
            $completedEmployeesQuery->whereHas('driver', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->driver}%");
            });
        }
        if ($request->filled('car')) {
            $completedVehiclesQuery->whereHas('vehicle', function($q) use ($request) {
                $q->where('plate_number', 'like', "%{$request->car}%");
            });
            $completedEmployeesQuery->whereHas('vehicle', function($q) use ($request) {
                $q->where('plate_number', 'like', "%{$request->car}%");
            });
        }
        if ($request->filled('start_date')) {
            $date = Carbon::parse($request->start_date)->startOfDay();
            $completedVehiclesQuery->where('updated_at', '>=', $date);
            $completedEmployeesQuery->where('updated_at', '>=', $date);
        }
        if ($request->filled('end_date')) {
            $date = Carbon::parse($request->end_date)->endOfDay();
            $completedVehiclesQuery->where('updated_at', '<=', $date);
            $completedEmployeesQuery->where('updated_at', '<=', $date);
        }

        $recentCompleted = $completedVehiclesQuery->get()
            ->concat($completedEmployeesQuery->get())
            ->sortByDesc('updated_at');
            
        return view('vehicle_manager.status.index', compact('activeTrips', 'recentCompleted'));
    }

    /**
     * Fetch active trips for AJAX polling.
     */
    public function fetchActiveTrips()
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;

        $activeVehiclesQuery = VehicleRequest::with(['driver', 'vehicle', 'employee', 'departmentHead'])
            ->where('status', 'approved')
            ->where('trip_status', 'started');

        $activeEmployeesQuery = \App\Models\EmployeeRequest::with(['driver', 'vehicle', 'employee'])
            ->where('status', 'approved')
            ->where('trip_status', 'started');

        if ($company_name) {
            $activeVehiclesQuery->whereHas('departmentHead', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
            $activeEmployeesQuery->whereHas('employee', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
        }

        $activeVehicles = $activeVehiclesQuery->get();
        $activeEmployees = $activeEmployeesQuery->get();

        $activeTrips = $activeVehicles->concat($activeEmployees)->sortByDesc('created_at');

        return response()->json([
            'html' => view('vehicle_manager.status.partials.active_trips_rows', compact('activeTrips'))->render()
        ]);
    }
    /**
     * Helper to get trip based on type.
     */
    private function getTrip($type, $id)
    {
        if ($type == 'vehicle') {
            return VehicleRequest::with(['driver', 'vehicle', 'employee', 'departmentHead'])->find($id);
        } elseif ($type == 'employee') {
            return \App\Models\EmployeeRequest::with(['driver', 'vehicle', 'employee'])->find($id);
        }
        return null;
    }

    /**
     * Show Trip Details.
     */
    public function showDetails($type, $id)
    {
        $trip = $this->getTrip($type, $id);
        if (!$trip) {
            return redirect()->back()->with('error', 'Trip not found.');
        }
        return view('vehicle_manager.status.show', compact('trip', 'type'));
    }

    /**
     * Download Trip Details PDF.
     */
    public function downloadPdf($type, $id)
    {
        $trip = $this->getTrip($type, $id);
        if (!$trip) {
            return redirect()->back()->with('error', 'Trip not found.');
        }

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vehicle_manager.status.pdf', compact('trip', 'type'));
            return $pdf->download('trip_details_' . $type . '_' . $id . '.pdf');
        } else {
             return redirect()->back()->with('error', 'PDF library is missing. Please contact developer to install "barryvdh/laravel-dompdf".');
        }
    }

    /**
     * Print Trip Details.
     */
    public function printDetails($type, $id)
    {
        $trip = $this->getTrip($type, $id);
        if (!$trip) {
            return redirect()->back()->with('error', 'Trip not found.');
        }
        return view('vehicle_manager.status.pdf', compact('trip', 'type'))->with('is_print', true);
    }

    /**
     * Download Trip Details as HTML.
     */
    public function downloadHtml($type, $id)
    {
        $trip = $this->getTrip($type, $id);
        if (!$trip) {
            return redirect()->back()->with('error', 'Trip not found.');
        }
        
        $html = view('vehicle_manager.status.pdf', compact('trip', 'type'))->render();
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="trip_details_' . $type . '_' . $id . '.html"');
    }

    /**
     * DISABLED: Admin cannot force-complete trips.
     * Only drivers can end their own trips via the driver dashboard.
     * 
     * Mark a trip as completed via AJAX from the monitoring page.
     */
    public function acceptTrip(Request $request)
    {
        // Admin is NOT allowed to manually stop/complete trips
        // Only drivers can end their trips
        return response()->json([
            'success' => false,
            'message' => 'Action not permitted. Only the driver can end this trip from their dashboard.'
        ], 403);
        
        /* ORIGINAL CODE - DISABLED
        $type = $request->type;
        $id = $request->id;
        $trip = $this->getTrip($type, $id);

        if (!$trip) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }

        // Logic to complete the trip
        $trip->update([
            'status' => 'completed',
            'trip_status' => 'finished',
            'trip_end_time' => Carbon::now(),
            'fuel_waste' => $request->fuel_waste ?? $trip->fuel_waste ?? 0 // Default to 0 if not provided
        ]);

        // Release Driver and Vehicle
        if ($trip->vehicle_id) {
            \App\Models\Car::where('id', $trip->vehicle_id)->update(['is_active' => 1]);
        }
        if ($trip->driver_id) {
            \App\Models\Driver::where('id', $trip->driver_id)->update(['available' => 1]);
        }

        // Notify Requester
        $requesterId = $trip->employee_id ?? $trip->department_head_id;
        $requesterType = isset($trip->employee_id) ? 'App\Models\Employee' : 'App\Models\DepartmentHead';

        if ($requesterId) {
            \App\Models\Notification::create([
                'user_id' => $requesterId,
                'user_type' => $requesterType,
                'message' => 'Your trip with car ' . ($trip->vehicle->plate_number ?? '') . ' has been marked as finished by Admin.',
                'type' => 'trip_completed',
                'is_read' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Trip marked as completed successfully.'
        ]);
        */
    }

    /**
     * Check for overdue trips for global alarm.
     */
    public function checkOverdueTrips(Request $request)
    {
        $now = Carbon::now();
        
        $user = null;
        foreach (['admin', 'vehicle_manager', 'super_admin'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                break;
            }
        }
        if (!$user) $user = auth()->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $company_name = $user->company_name ?? null;
        
        $overdueVehiclesQuery = VehicleRequest::with(['vehicle', 'driver', 'departmentHead'])
            ->where('status', 'approved')
            ->whereNull('trip_end_time')
            ->whereNotNull('trip_start_time');

        $overdueEmployeesQuery = \App\Models\EmployeeRequest::with(['vehicle', 'driver', 'employee'])
            ->where('status', 'approved')
            ->whereNull('trip_end_time')
            ->whereNotNull('trip_start_time');

        if ($company_name) {
            $overdueVehiclesQuery->whereHas('departmentHead', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
            $overdueEmployeesQuery->whereHas('employee', function($q) use ($company_name) {
                $q->where('company_name', $company_name);
            });
        }

        $overdueVehicles = $overdueVehiclesQuery->get()
            ->filter(function($trip) use ($now) {
                $endTime = $trip->end_at ?? $trip->end_time;
                if (!$endTime) return false;
                $scheduledEnd = Carbon::parse($endTime);
                return $scheduledEnd->lt($now) && !($trip->overdue_notified ?? false);
            });

        $overdueEmployees = $overdueEmployeesQuery->get()
            ->filter(function($trip) use ($now) {
                $endTime = $trip->end_at ?? $trip->end_time;
                if (!$endTime) return false;
                $scheduledEnd = Carbon::parse($endTime);
                return $scheduledEnd->lt($now) && !($trip->overdue_notified ?? false);
            });

        $returnedTrips = [];
        
        foreach ($overdueVehicles as $trip) {
            $tripCompany = $trip->departmentHead->company_name ?? null;
            $carName = $trip->vehicle ? "{$trip->vehicle->plate_number} - {$trip->vehicle->name}" : "Unknown Vehicle";
            $route = "{$trip->start_location} → {$trip->end_location}";
            $driverName = $trip->driver->name ?? 'Unknown';

            $notifData = [
                'car_name' => $trip->vehicle->name ?? 'N/A',
                'car_plate_number' => $trip->vehicle->plate_number ?? 'N/A',
                'car_code' => $trip->vehicle->plate_code ?? ($trip->vehicle->plate_number ?? 'N/A'),
                'driver_name' => $driverName,
                'driver_phone' => $trip->driver->phone ?? 'N/A',
                'driver_photo' => $trip->driver->profile_photo ? asset('storage/' . $trip->driver->profile_photo) : null,
                'route' => $route,
                'type' => 'vehicle',
                'id' => $trip->id
            ];

            $message = "A vehicle has completed its estimated trip duration and is marked as Arrived.\n{$carName}\n{$route}";

            /* 
            // 1. Notify Driver
            if ($trip->driver_id) {
                \App\Helpers\NotificationHelper::create($trip->driver_id, 'App\Models\Driver', 'trip_overdue', $message, route('driver.assigned_work'), "Trip Time Exceeded!", $notifData);
            }
            
            // 2. Notify Admins and Super Admins
            if ($tripCompany) {
                $admins = \App\Models\Admin::where('company_name', $tripCompany)->get();
                foreach($admins as $adm) {
                    \App\Helpers\NotificationHelper::create($adm->id, 'App\Models\Admin', 'trip_overdue', $message, route('vehicle_manager.status.show', ['type' => 'vehicle', 'id' => $trip->id]), "Trip Time Exceeded!", $notifData);
                }
            }
            
            $superAdmins = \App\Models\SuperAdmin::all();
            foreach($superAdmins as $sa) {
                \App\Helpers\NotificationHelper::create($sa->id, 'App\Models\SuperAdmin', 'trip_overdue', $message, route('vehicle_manager.status.show', ['type' => 'vehicle', 'id' => $trip->id]), "Trip Time Exceeded!", $notifData);
            }
            */
            
            // Mark as notified in DB
            $trip->update(['overdue_notified' => true]);
            $returnedTrips[] = ['id' => $trip->id, 'type' => 'vehicle', 'car_name' => $carName, 'route' => $route];
        }

        foreach ($overdueEmployees as $trip) {
            $tripCompany = $trip->employee->company_name ?? null;
            $carName = $trip->vehicle ? "{$trip->vehicle->plate_number} - {$trip->vehicle->name}" : "Unknown Vehicle";
            $route = "{$trip->start_location} → {$trip->end_location}";
            $driverName = $trip->driver->name ?? 'Unknown';

            $notifData = [
                'car_name' => $trip->vehicle->name ?? 'N/A',
                'car_plate_number' => $trip->vehicle->plate_number ?? 'N/A',
                'car_code' => $trip->vehicle->plate_code ?? ($trip->vehicle->plate_number ?? 'N/A'),
                'driver_name' => $driverName,
                'driver_phone' => $trip->driver->phone ?? 'N/A',
                'driver_photo' => $trip->driver->profile_photo ? asset('storage/' . $trip->driver->profile_photo) : null,
                'route' => $route,
                'type' => 'employee',
                'id' => $trip->id
            ];

            $message = "A vehicle has completed its estimated trip duration and is marked as Arrived.\n{$carName}\n{$route}";

            /*
            // 1. Notify Driver
            if ($trip->driver_id) {
                \App\Helpers\NotificationHelper::create($trip->driver_id, 'App\Models\Driver', 'trip_overdue', $message, route('driver.assigned_work'), "Trip Time Exceeded!", $notifData);
            }
            
            // 2. Notify Admins and Super Admins
            if ($tripCompany) {
                $admins = \App\Models\Admin::where('company_name', $tripCompany)->get();
                foreach($admins as $adm) {
                    \App\Helpers\NotificationHelper::create($adm->id, 'App\Models\Admin', 'trip_overdue', $message, route('vehicle_manager.status.show', ['type' => 'employee', 'id' => $trip->id]), "Trip Time Exceeded!", $notifData);
                }
            }

            $superAdmins = \App\Models\SuperAdmin::all();
            foreach($superAdmins as $sa) {
                \App\Helpers\NotificationHelper::create($sa->id, 'App\Models\SuperAdmin', 'trip_overdue', $message, route('vehicle_manager.status.show', ['type' => 'employee', 'id' => $trip->id]), "Trip Time Exceeded!", $notifData);
            }
            */
            
            // Mark as notified
            $trip->update(['overdue_notified' => true]);
            $returnedTrips[] = ['id' => $trip->id, 'type' => 'employee', 'car_name' => $carName, 'route' => $route];
        }

        return response()->json([
            'overdue_trips' => $returnedTrips,
            'count' => count($returnedTrips)
        ]);
    }
}
