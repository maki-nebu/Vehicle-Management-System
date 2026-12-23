<?php
namespace App\Http\Controllers;
use App\Models\VehicleRequest;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class VehicleRequestController extends Controller {
    public function __construct()
    {
        $this->middleware('permission:manage_vehicle_requests');
    }

    public function index(Request $request){
        $company = auth()->user()->company_name;
        $query = VehicleRequest::with(['employee','vehicle','driver','departmentHead']);

        if ($company) {
            $query->where(function($q) use ($company) {
                $q->whereHas('employee', function($eq) use ($company) {
                    $eq->where('company_name', $company);
                })->orWhereHas('departmentHead', function($dhq) use ($company) {
                    $dhq->where('company_name', $company);
                });
            });
        }

        // Filtering by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtering by Location
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function($q) use ($loc) {
                $q->where('start_location', 'like', "%{$loc}%")
                  ->orWhere('end_location', 'like', "%{$loc}%")
                  ->orWhere('destination', 'like', "%{$loc}%");
            });
        }

        // Filtering by Date
        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        // Global search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('start_location', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhereHas('employee', function($eq) use ($search) {
                      $eq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('departmentHead', function($dhq) use ($search) {
                      $dhq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $requests = $query->latest()->paginate(20)->appends($request->all());
        return view('vehicle_manager.receive_request.index', compact('requests'));
    }

    public function create(){
        // simplified: load employees for current user's bureau, etc.
        return view('vehicle_manager.receive_request.create');
    }

    public function store(Request $r){
        $r->validate(['employee_id'=>'required','purpose'=>'required','start_at'=>'required']);
        $vehicleRequest = VehicleRequest::create($r->only(['employee_id','purpose','start_at','end_at','notes']));
        
        // Notify Super Admins about new vehicle request
        $superAdmins = \App\Models\SuperAdmin::all();
        $employee = \App\Models\Employee::find($r->employee_id);
        
        foreach ($superAdmins as $superAdmin) {
            \App\Helpers\NotificationHelper::create(
                $superAdmin->id,
                'App\Models\SuperAdmin',
                'request',
                "New vehicle request from {$employee->name} at {$employee->company_name}. Purpose: {$r->purpose}",
                route('super_admin.requests.index'),
                'Vehicle Request Submitted',
                [
                    'employee_name' => $employee->name,
                    'company_name' => $employee->company_name,
                    'purpose' => $r->purpose
                ]
            );
        }
        
        return redirect()->route('requests.index')->with('success','Request submitted.');
    }

    public function showApproveForm($id)
    {
        $request = VehicleRequest::with(['employee', 'bureau'])->findOrFail($id);
        $vehicles = Vehicle::where('bureau_id', $request->bureau_id)->where('status', 'available')->get();
        $drivers = Driver::where('bureau_id', $request->bureau_id)->where('available', true)->get();

        return view('vehicle_manager.receive_request.assign', compact('request', 'vehicles', 'drivers'));
    }

    public function approve(Request $r, $id)
    {
        $request = VehicleRequest::findOrFail($id);
        
        $r->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_location' => 'required|string',
            'end_location' => 'required|string',
        ]);

        $vehicle = Vehicle::find($r->vehicle_id);
        $driver = Driver::find($r->driver_id);

        $request->update([
            'status' => 'approved',
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
            'start_location' => $r->start_location,
            'end_location' => $r->end_location,
            'trip_status' => 'scheduled',
        ]);

        $vehicle->update(['status' => 'assigned']);
        $driver->update(['available' => false]);

        // Create Notification for the Employee
        Notification::create([
            'user_id' => $request->employee_id,
            'user_type' => 'App\Models\Employee',
            'type' => 'employee',
            'message' => 'Your request for ' . $vehicle->name . ' has been approved. Driver: ' . $driver->name,
            'link' => route('employee.requests'),
            'is_read' => false,
        ]);

        // ✅ SEND SMS TO DRIVER
        $smsStatus = '';
        try {
            $smsService = new \App\Services\SmsService();
            $driverPhone = $smsService->resolvePhone($driver);
            if ($driverPhone) {
                $smsService->sendTripAssignmentNotification($driver, $request);
                $smsStatus = ' SMS notification sent to driver ' . $driver->name . ' (' . $driverPhone . ').';
            } else {
                $smsStatus = ' Warning: Driver ' . $driver->name . ' has no phone number. SMS not sent.';
                \Log::warning('Driver has no phone number', ['driver_id' => $driver->id, 'driver_name' => $driver->name]);
            }
        } catch (\Exception $e) {
            \Log::error('SMS send failed: ' . $e->getMessage());
            $smsStatus = ' SMS sending failed. Check logs for details.';
        }

        return redirect()->route('requests.index')->with('success', 'Request approved and assigned to driver ' . $driver->name . '.' . $smsStatus);
    }

    public function reject(VehicleRequest $request){
        $request->update(['status'=>'rejected']);
        
        Notification::create([
            'user_id' => $request->employee_id,
            'user_type' => 'App\Models\Employee',
            'type' => 'employee',
            'message' => 'Your request has been rejected.',
            'link' => route('employee.requests'),
            'is_read' => false,
        ]);

        return redirect()->back()->with('success','Rejected.');
    }

    public function complete(VehicleRequest $request){
        $request->update(['status'=>'completed']);
        if($request->vehicle) $request->vehicle->update(['status'=>'available']);
        if($request->driver) $request->driver->update(['available'=>true]);

        Notification::create([
            'user_id' => $request->employee_id,
            'user_type' => 'App\Models\Employee',
            'type' => 'employee',
            'message' => 'Your trip has been marked as completed.',
            'link' => route('employee.requests'),
            'is_read' => false,
        ]);

        return redirect()->back()->with('success','Marked complete.');
    }

    public function activeTrips()
    {
        $requests = VehicleRequest::where('status', 'approved')
            ->whereIn('trip_status', ['scheduled', 'started'])
            ->with(['employee', 'vehicle', 'driver'])
            ->latest()
            ->get();
        return view('vehicle_manager.vehicle_request.active_trips', compact('requests'));
    }

    public function showTrackTrip($id)
    {
        $request = VehicleRequest::with(['employee', 'vehicle', 'driver'])->findOrFail($id);
        return view('vehicle_manager.vehicle_request.track_trip', compact('request'));
    }

    public function startTrip(Request $r, $id)
    {
        $request = VehicleRequest::findOrFail($id);
        $r->validate(['initial_fuel' => 'required']);

        $request->update([
            'trip_status' => 'started',
            'trip_start_time' => now(),
            'initial_fuel' => $r->initial_fuel,
        ]);

        return redirect()->back()->with('success', 'Trip started! Timer running.');
    }

    public function endTrip(Request $r, $id)
    {
        $request = VehicleRequest::findOrFail($id);
        $r->validate(['fuel_waste' => 'required']);

        $request->update([
            'trip_status' => 'finished',
            'trip_end_time' => now(),
            'fuel_waste' => $r->fuel_waste,
            'status' => 'completed'
        ]);

        if ($request->vehicle) $request->vehicle->update(['status' => 'available']);
        if ($request->driver) $request->driver->update(['available' => true]);

        return redirect()->route('admin.active_trips')->with('success', 'Trip finished. Resources freed.');
    }
}
