<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use App\Models\EmployeeRequest;
use App\Models\Driver;
use App\Models\Car;
use App\Models\DataConnection;
use Illuminate\Http\Request;

class ReceiveRequestController extends Controller
{
    public function __construct()
    {
        // Explicitly check for permission on 'vehicle_manager' guard
        $this->middleware('permission:manage_vehicle_requests,vehicle_manager');
    }

    public function departmentHead(Request $request)
    {
        $user = auth()->user();
        $query = VehicleRequest::whereNotNull('department_head_id')
            ->whereHas('departmentHead', function($q) use ($user) {
                if ($user && isset($user->company_name)) {
                    $q->where('company_name', $user->company_name);
                }
            })
            ->with(['departmentHead', 'driver', 'vehicle']);

        // Filter by Head Name
        if ($request->filled('head')) {
            $query->whereHas('departmentHead', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->head}%");
            });
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Location
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function($q) use ($loc) {
                $q->where('start_location', 'like', "%{$loc}%")
                  ->orWhere('end_location', 'like', "%{$loc}%")
                  ->orWhere('destination', 'like', "%{$loc}%");
            });
        }

        // Global Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhereHas('departmentHead', function($dhq) use ($search) {
                      $dhq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Date Range (Renamed from start_date/end_date to match common filter or keeping it)
        if ($request->filled('start_date')) {
            $query->whereDate('start_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('start_at', '<=', $request->end_date);
        }
        
        // Match specific date logic like employee
        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        $requests = $query->latest()
            ->paginate(10)
            ->appends($request->all());

        return view('vehicle_manager.receive_request.department_head', compact('requests'));
    }

    public function employee(Request $request)
    {
        $user = auth()->user();
        $query = EmployeeRequest::where(function($q) {
                $q->where('dept_head_status', 'approved')
                  ->orWhere('is_urgent', true);
            })
            ->whereHas('employee', function($q) use ($user) {
                if ($user && isset($user->company_name)) {
                    $q->where('company_name', $user->company_name);
                }
            })
            ->with(['employee', 'driver', 'vehicle']);

        // Filter by Employee Name
        if ($request->filled('employee')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->employee}%");
            });
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Location
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function($q) use ($loc) {
                $q->where('start_location', 'like', "%{$loc}%")
                  ->orWhere('end_location', 'like', "%{$loc}%")
                  ->orWhere('destination', 'like', "%{$loc}%");
            });
        }

        // Global Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhereHas('employee', function($eq) use ($search) {
                      $eq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Date Range
        if ($request->filled('start_date')) {
            $query->whereDate('start_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('start_at', '<=', $request->end_date);
        }

        // Match specific date logic
        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        $requests = $query->latest()
            ->paginate(10)
            ->appends($request->all());

        return view('vehicle_manager.receive_request.employee', compact('requests'));
    }

    /**
     * Show the assignment form for EmployeeRequest.
     */
    public function assignEmployee($id)
    {
        $user = auth()->user();

        // Sync availability based on active trips
        (new \App\Services\SmartProcessing\SmartFleetEngine())->syncAvailability($user->company_name ?? null);

        $request = EmployeeRequest::findOrFail($id);
        
        // Only show AVAILABLE drivers and cars for assignment
        $driverQuery = Driver::where('available', 1);
        $carQuery = Car::where('is_active', 1)->where('is_available', 1);

        if ($user && isset($user->company_name)) {
            $driverQuery->where('company_name', $user->company_name);
            $carQuery->where('company_name', $user->company_name);
        }

        $drivers = $driverQuery->get();
        $cars = $carQuery->with('driver')->get();

        $formAction = route('vehicle_manager.requests.employee.store_assignment', $id);
        $cancelRoute = route('vehicle_manager.requests.employee');
        
        return view('vehicle_manager.receive_request.assign', compact('request', 'drivers', 'cars', 'formAction', 'cancelRoute'));
    }

    /**
     * Store the assignment for EmployeeRequest.
     */
    public function storeAssignmentEmployee(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'car_id' => 'required|exists:cars,id',
        ]);

        $employeeRequest = EmployeeRequest::findOrFail($id);
        
        // Assign driver and vehicle (they become busy when driver starts the trip)
        $employeeRequest->update([
            'driver_id' => $request->driver_id,
            'vehicle_id' => $request->car_id,
            'notes' => $request->notes,
            'status' => 'approved', 
        ]);

        // Create Data Connection Snapshot for cards
        DataConnection::updateOrCreate(
            ['request_id' => $id, 'request_type' => 'employee'],
            [
                'employee_name' => $employeeRequest->employee->name ?? 'N/A',
                'employee_phone' => $employeeRequest->employee->phone ?? 'N/A',
                'employee_photo' => $employeeRequest->employee->profile_photo,
                'department' => $employeeRequest->employee->department ?? 'N/A',
                'driver_name' => $employeeRequest->driver->name ?? 'N/A',
                'driver_phone' => is_array($employeeRequest->driver->phone_numbers) ? implode(', ', $employeeRequest->driver->phone_numbers) : $employeeRequest->driver->phone_numbers,
                'driver_photo' => $employeeRequest->driver->profile_photo,
                'car_name' => $employeeRequest->vehicle->name ?? 'N/A',
                'car_code' => $employeeRequest->vehicle->plate_number ?? 'N/A',
                'car_type' => $employeeRequest->vehicle->type ?? 'N/A',
                'car_photo' => $employeeRequest->vehicle->image,
            ]
        );


        // 1. Notify Driver with Employee Details
        $driverData = [
            'employee_name' => $employeeRequest->employee->name ?? 'N/A',
            'employee_phone' => $employeeRequest->employee->phone ?? 'N/A',
            'department' => $employeeRequest->employee->department ?? 'N/A',
            'employee_photo' => $employeeRequest->employee->profile_photo ? asset('uploads/Employee/' . $employeeRequest->employee->profile_photo) : null
        ];
        $driverNotif = \App\Helpers\NotificationHelper::create(
            $request->driver_id,
            'App\Models\Driver',
            'trip_assigned',
            "You have been assigned a new trip.",
            route('driver.assigned_work'), // Fallback link
            'New Trip Assigned',
            $driverData
        );
        // Create Link for Driver
        \App\Models\NotificationLink::create([
            'notification_id' => $driverNotif->id,
            'action' => 'vehicle_assignment',
            'receiver_role' => 'driver',
            'vehicle_request_id' => $employeeRequest->id, // Passing ID just in case, though route is index
            'route_name' => 'driver.assigned_work'
        ]);

        // 2. Notify Employee with Driver & Car Details
        $empData = [
            'driver_name' => $employeeRequest->driver->name ?? 'N/A',
            'driver_phone' => $employeeRequest->driver->phone ?? 'N/A',
            'driver_photo' => $employeeRequest->driver->profile_photo ? asset('uploads/Driver/' . $employeeRequest->driver->profile_photo) : null,
            'car_name' => $employeeRequest->vehicle->name ?? 'N/A',
            'car_code' => $employeeRequest->vehicle->plate_number ?? 'N/A'
        ];
        $empNotif = \App\Helpers\NotificationHelper::create(
            $employeeRequest->employee_id,
            'App\Models\Employee',
            'request_status_update',
            "Your vehicle request has been approved.",
            route('employee.requests'), // Fallback
            'Vehicle Assigned',
            $empData
        );
        // Create Link for Employee
        \App\Models\NotificationLink::create([
            'notification_id' => $empNotif->id,
            'action' => 'vehicle_assignment',
            'receiver_role' => 'employee',
            'vehicle_request_id' => $employeeRequest->id,
            'route_name' => 'employee.requests.show' // Specific show page
        ]);

        // 3. Notify Department Head
        if ($employeeRequest->departmentHead) {
            $dhNotif = \App\Helpers\NotificationHelper::create(
                $employeeRequest->departmentHead->id,
                'App\Models\DepartmentHead',
                'request_status_update',
                "Employee " . ($employeeRequest->employee->name ?? 'Request') . "'s trip approved. Resources assigned.",
                route('department.requests')
            );
            // Create Link for DH
            \App\Models\NotificationLink::create([
                'notification_id' => $dhNotif->id,
                'action' => 'vehicle_assignment',
                'receiver_role' => 'department_head',
                'vehicle_request_id' => $employeeRequest->id,
                'route_name' => 'department.requests' // Index page for viewing employee requests
            ]);
        }

        // ✅ SEND SMS TO DRIVER
        $smsStatus = '';
        try {
            $driver = \App\Models\Driver::find($employeeRequest->driver_id);
            $smsService = new \App\Services\SmsService();
            $driverPhone = $driver ? $smsService->resolvePhone($driver) : null;
            if ($driver && $driverPhone) {
                $smsService->sendTripAssignmentNotification($driver, $employeeRequest);
                $smsStatus = ' SMS notification sent to driver ' . $driver->name . ' (' . $driverPhone . ').';
            } else {
                $smsStatus = ' Warning: Driver has no phone number. SMS not sent.';
                \Log::warning('Driver has no phone number', ['driver_id' => $request->driver_id]);
            }
        } catch (\Exception $e) {
            \Log::error('SMS send failed: ' . $e->getMessage());
            $smsStatus = ' SMS sending failed. Check logs for details.';
        }

        return redirect()->route('vehicle_manager.requests.employee')
            ->with('success', 'Employee Request assigned successfully.' . $smsStatus);
    }

    /**
     * Reject Employee Request
     */
    public function rejectEmployee(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $employeeRequest = EmployeeRequest::findOrFail($id);
        
        $employeeRequest->update([
            'status' => 'rejected',
            'admin_rejection_reason' => $request->rejection_reason
        ]);

        // 1. Notify Employee
        $empNotif = \App\Helpers\NotificationHelper::create(
            $employeeRequest->employee_id,
            'App\Models\Employee',
            'request_status_update',
            "Your Request to " . ($employeeRequest->end_location ?? $employeeRequest->destination ?? 'Destination') . " was Rejected by Admin. Reason: " . ($request->rejection_reason ?? 'No reason provided'),
            route('employee.requests')
        );
        \App\Models\NotificationLink::create([
            'notification_id' => $empNotif->id,
            'action' => 'vehicle_rejection',
            'receiver_role' => 'employee',
            'vehicle_request_id' => $employeeRequest->id,
            'route_name' => 'employee.requests.show' // They can still view rejected request details
        ]);

        // 2. Notify Department Head
        if ($employeeRequest->departmentHead) {
            \App\Helpers\NotificationHelper::create(
                $employeeRequest->departmentHead->id,
                'App\Models\DepartmentHead',
                'request_status_update',
                "Employee " . ($employeeRequest->employee->name ?? 'Request') . "'s trip to " . ($employeeRequest->end_location ?? $employeeRequest->destination ?? 'Destination') . " was rejected by Admin.",
                route('department.requests')
            );
             // No specific link for DH rejection notification needed other than index, or maybe same show link if they have access
        }

        return redirect()->back()->with('success', 'Request rejected.');
    }

    /**
     * Show the assignment form (Verify page) for Dept Head Requests.
     */
    public function assign($id)
    {
        $user = auth()->user();

        // Sync availability based on active trips
        (new \App\Services\SmartProcessing\SmartFleetEngine())->syncAvailability($user->company_name ?? null);

        $request = VehicleRequest::with('departmentHead')->findOrFail($id);
        
        // Only show AVAILABLE drivers and cars for assignment
        $driverQuery = Driver::where('available', 1);
        $carQuery = Car::where('is_active', 1)->where('is_available', 1);

        if ($user && isset($user->company_name)) {
            $driverQuery->where('company_name', $user->company_name);
            $carQuery->where('company_name', $user->company_name);
        }

        $drivers = $driverQuery->get();
        $cars = $carQuery->with('driver')->get();

        $formAction = route('vehicle_manager.requests.store_assignment', $id);
        $cancelRoute = route('vehicle_manager.requests.department_head');

        return view('vehicle_manager.receive_request.assign', compact('request', 'drivers', 'cars', 'formAction', 'cancelRoute'));
    }

    /**
     * Store the assignment (Accept) for Dept Head Requests.
     */
    public function storeAssignment(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'car_id' => 'required|exists:cars,id',
        ]);

        $vehicleRequest = VehicleRequest::findOrFail($id);

        // Assign driver and vehicle
        $vehicleRequest->update([
            'driver_id' => $request->driver_id,
            'vehicle_id' => $request->car_id, 
            'notes' => $request->notes, 
            'status' => 'approved',
            'admin_status' => 'approved'
        ]);

        // Create Data Connection Snapshot for cards
        DataConnection::updateOrCreate(
            ['request_id' => $id, 'request_type' => 'vehicle'],
            [
                'employee_name' => $vehicleRequest->departmentHead->name ?? 'N/A',
                'employee_phone' => is_array($vehicleRequest->departmentHead->phone_numbers) ? implode(', ', $vehicleRequest->departmentHead->phone_numbers) : $vehicleRequest->departmentHead->phone_numbers,
                'employee_photo' => $vehicleRequest->departmentHead->profile_photo,
                'department' => $vehicleRequest->departmentHead->department ?? 'N/A',
                'driver_name' => $vehicleRequest->driver->name ?? 'N/A',
                'driver_phone' => is_array($vehicleRequest->driver->phone_numbers) ? implode(', ', $vehicleRequest->driver->phone_numbers) : $vehicleRequest->driver->phone_numbers,
                'driver_photo' => $vehicleRequest->driver->profile_photo,
                'car_name' => $vehicleRequest->vehicle->name ?? 'N/A',
                'car_code' => $vehicleRequest->vehicle->plate_number ?? 'N/A',
                'car_type' => $vehicleRequest->vehicle->type ?? 'N/A',
                'car_photo' => $vehicleRequest->vehicle->image,
            ]
        );

        // ... Notifications ...
        // (Maintaining existing notification logic roughly)
        // 1. Notify Driver with Dept Head Details
        $driverData = [
            'employee_name' => $vehicleRequest->departmentHead->name ?? 'N/A',
            'employee_phone' => is_array($vehicleRequest->departmentHead->phone_numbers) ? implode(', ', $vehicleRequest->departmentHead->phone_numbers) : $vehicleRequest->departmentHead->phone_numbers,
            'department' => $vehicleRequest->departmentHead->department ?? 'N/A',
            'employee_photo' => $vehicleRequest->departmentHead->profile_photo ? asset('uploads/DepartmentHead/' . $vehicleRequest->departmentHead->profile_photo) : null
        ];
        $driverNotif = \App\Helpers\NotificationHelper::create(
            $request->driver_id,
            'App\Models\Driver',
            'trip_assigned',
            "You have been assigned a new trip.",
            route('driver.assigned_work'),
            'New Trip Assigned',
            $driverData
        );
        \App\Models\NotificationLink::create([
            'notification_id' => $driverNotif->id,
            'action' => 'vehicle_assignment',
            'receiver_role' => 'driver',
            'vehicle_request_id' => $vehicleRequest->id,
            'route_name' => 'driver.assigned_work'
        ]);

        // 2. Notify Department Head with Driver & Car Details
        if ($vehicleRequest->department_head_id) {
            $dhData = [
                'driver_name' => $vehicleRequest->driver->name ?? 'N/A',
                'driver_phone' => $vehicleRequest->driver->phone ?? 'N/A',
                'driver_photo' => $vehicleRequest->driver->profile_photo ? asset('uploads/Driver/' . $vehicleRequest->driver->profile_photo) : null,
                'car_name' => $vehicleRequest->vehicle->name ?? 'N/A',
                'car_code' => $vehicleRequest->vehicle->plate_number ?? 'N/A'
            ];
            $dhNotif = \App\Helpers\NotificationHelper::create(
                $vehicleRequest->department_head_id,
                'App\Models\DepartmentHead',
                'request_status_update',
                "Your vehicle request has been approved.",
                route('department.my_requests'),
                'Vehicle Assigned',
                $dhData
            );
            \App\Models\NotificationLink::create([
                'notification_id' => $dhNotif->id,
                'action' => 'vehicle_assignment',
                'receiver_role' => 'department_head',
                'vehicle_request_id' => $vehicleRequest->id,
                'route_name' => 'department.my_requests' // Index page
            ]);
        }

        // ✅ SEND SMS TO DRIVER
        $smsStatus = '';
        try {
            $driver = \App\Models\Driver::find($vehicleRequest->driver_id);
            $smsService = new \App\Services\SmsService();
            $driverPhone = $driver ? $smsService->resolvePhone($driver) : null;
            if ($driver && $driverPhone) {
                $smsService->sendTripAssignmentNotification($driver, $vehicleRequest);
                $smsStatus = ' SMS notification sent to driver ' . $driver->name . ' (' . $driverPhone . ').';
            } else {
                $smsStatus = ' Warning: Driver has no phone number. SMS not sent.';
                \Log::warning('Driver has no phone number', ['driver_id' => $request->driver_id]);
            }
        } catch (\Exception $e) {
            \Log::error('SMS send failed: ' . $e->getMessage());
            $smsStatus = ' SMS sending failed. Check logs for details.';
        }

        return redirect()->route('vehicle_manager.requests.department_head')
            ->with('success', 'Request verified and assigned successfully.' . $smsStatus);
    }

    /**
    * Reject the request (Dept Head).
    */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);
        
        $vehicleRequest = VehicleRequest::findOrFail($id);
        
        $vehicleRequest->update([
            'status' => 'rejected',
            'admin_status' => 'rejected',
            'admin_rejection_reason' => $request->rejection_reason
        ]);

        // Notifications...
        if ($vehicleRequest->department_head_id) {
             \App\Helpers\NotificationHelper::create(
                $vehicleRequest->department_head_id,
                'App\Models\DepartmentHead',
                'request_status_update',
                "Your Request to " . ($vehicleRequest->end_location ?? $vehicleRequest->destination ?? 'Destination') . " was Rejected by Admin. Reason: " . ($request->rejection_reason ?? 'No reason provided'),
                route('department.my_requests')
            );
        }

        return redirect()->back()->with('success', 'Request rejected.');
    }

    /**
     * Delete the request.
     */
    public function destroy($id)
    {
        $vehicleRequest = VehicleRequest::findOrFail($id);
        
        // Optional: Add logic to prevent deleting if trip is active or detailed checks
        // For now, allow deletion (cascading deletes usually handled by DB, but here we just delete the row)
        
        $vehicleRequest->delete();

        return redirect()->back()->with('success', 'Request deleted successfully.');
    }

    // Deleted local syncAvailability as it's now in SmartFleetEngine
}
