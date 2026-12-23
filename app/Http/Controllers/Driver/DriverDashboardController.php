<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use App\Models\FuelRequest;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DriverDashboardController extends Controller
{
    public function index()
    {
        $driverId = Auth::guard('driver')->id();

        $assignedTrips = VehicleRequest::where('driver_id', $driverId)->where('status', 'approved')->count();
        $completedTrips = VehicleRequest::where('driver_id', $driverId)->where('trip_status', 'completed')->count();
        $totalTrips = VehicleRequest::where('driver_id', $driverId)->count();
        
        try {
            $pendingFuel = \App\Models\FuelRequest::where('driver_id', $driverId)->where('status', 'pending')->count();
        } catch (\Exception $e) {
            $pendingFuel = 0;
        }

        $currentAssignments = VehicleRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->with(['departmentHead', 'employee', 'vehicle'])
            ->latest()
            ->take(6)
            ->get();

        // Fetch Performance Trends (Driver Trips Last 6 Months)
        $performanceTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = VehicleRequest::where('driver_id', $driverId)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            
            $performanceTrends[] = [
                'month' => $month->format('M'),
                'count' => $count
            ];
        }

        // AI Intelligence: Calculate a Safety Score (Simulated based on historical data)
        // Drivers with higher completed trips relative to total and consistent maintenance have higher scores.
        $safetyScore = 90; // Default base
        if ($totalTrips > 0) {
            $completionRate = ($completedTrips / $totalTrips) * 100;
            $safetyScore = round($completionRate * 0.9 + 10); // Simple heuristic
        }
        $safetyScore = min(100, max(60, $safetyScore)); // Keep it between 60-100

        // Get the car currently assigned or used to show its health
        $lastCarUsed = null;
        if ($currentAssignments->count() > 0) {
            $lastCarUsed = $currentAssignments->first()->vehicle;
        }

        return view('driver.dashboard', compact(
            'assignedTrips',
            'completedTrips',
            'pendingFuel',
            'totalTrips',
            'currentAssignments',
            'performanceTrends',
            'safetyScore',
            'lastCarUsed'
        ));
    }

    public function assignedWork()
    {
        $driverId = Auth::guard('driver')->id();

        // Mark assigned trip notifications as read
        \App\Models\Notification::where('user_id', $driverId)
            ->where('user_type', 'App\Models\Driver')
            ->where('type', 'trip_assigned')
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        $vRequests = VehicleRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereIn('trip_status', ['not_started', 'started', 'scheduled', 'pending'])
                      ->orWhereNull('trip_status');
            })
            ->with(['departmentHead', 'employee', 'vehicle'])
            ->latest()
            ->get();

        foreach($vRequests as $req) {
            $req->request_type = 'vehicle';
            $req->connection = \App\Models\DataConnection::where('request_id', $req->id)
                ->where('request_type', 'vehicle')
                ->first();
        }

        $eRequests = \App\Models\EmployeeRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereIn('trip_status', ['not_started', 'started', 'scheduled', 'pending'])
                      ->orWhereNull('trip_status');
            })
            ->with(['employee', 'vehicle'])
            ->latest()
            ->get();

        foreach($eRequests as $req) {
            $req->request_type = 'employee';
            $req->connection = \App\Models\DataConnection::where('request_id', $req->id)
                ->where('request_type', 'employee')
                ->first();
        }

        $requests = $vRequests->concat($eRequests)->sortByDesc('created_at');

        return view('driver.assigned_work', compact('requests'));
    }

    public function fuelRequestCreate()
    {
        // Fetch all active cars
        $cars = \App\Models\Car::where('is_active', true)->get();
        
        // Get the logged-in driver with their assigned car
        $driver = Auth::guard('driver')->user();
        $assignedCar = $driver->assignedCar;
        
        return view('driver.fuel_request', compact('cars', 'assignedCar'));
    }

    public function fuelRequestStore(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'current_fuel_level' => 'required|numeric|min:0|max:100',
            'liters_requested' => 'required|numeric|min:1|max:200',
            'price_per_liter' => 'required|numeric|min:0',
            'reason' => 'nullable|string|max:500',
            'current_mileage' => 'nullable|numeric|min:0',
            'total_price' => 'nullable|numeric|min:0',
        ]);

        $driverId = Auth::guard('driver')->id();
        
        // Find if this car is associated with active VehicleRequest just for reference (optional)
        // Or leave vehicle_request_id null as requested by "fetch from table car".
        // The user wants to select a car directly.

        // Find active vehicle request (trip) for context
        $activeTrip = VehicleRequest::where('driver_id', $driverId)
            ->where('vehicle_id', $request->car_id)
            ->whereIn('trip_status', ['started', 'active']) // Assuming these are active statuses
            ->latest()
            ->first();

        FuelRequest::create([
            'driver_id' => $driverId,
            'car_id' => $request->car_id,
            'vehicle_request_id' => $activeTrip ? $activeTrip->id : null,
            'liters_requested' => $request->liters_requested,
            'reason' => $request->reason,
            'current_fuel_level' => $request->current_fuel_level,
            'current_mileage' => $request->current_mileage,
            'price_per_liter' => $request->price_per_liter,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'company_name' => Auth::guard('driver')->user()->company_name ?? 'Default Company',
        ]);

        // Notify All Admins about new Fuel Request
        try {
            $admins = \App\Models\Admin::all();
            foreach($admins as $admin) {
                 \App\Helpers\NotificationHelper::create(
                    $admin->id,
                    'App\Models\Admin',
                    'fuel_request',
                    "New Fuel Request: " . Auth::guard('driver')->user()->name . " requested " . $request->liters_requested . "L.",
                    route('admin.fuel_request.index')
                );
            }
        } catch (\Exception $e) {
            // Log error
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Fuel request submitted successfully!'
            ]);
        }

        return redirect()->route('driver.fuel.index')
            ->with('success', 'Fuel request submitted successfully!');
    }

    public function fuelRequestIndex()
    {
        return view('driver.fuel_requests');
    }

    public function fuelRequestEdit($id)
    {
        $driverId = Auth::guard('driver')->id();
        $request = FuelRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->firstOrFail();

        // Only allow editing pending requests
        if ($request->status !== 'pending') {
            return redirect()->route('driver.fuel.index')
                ->with('error', 'Only pending fuel requests can be edited.');
        }

        $cars = Car::where('is_active', true)->get();
        return view('driver.fuel_edit', compact('request', 'cars'));
    }

    public function fuelRequestUpdate(Request $request, $id)
    {
        $driverId = Auth::guard('driver')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->firstOrFail();

        // Only allow updating pending requests
        if ($fuelRequest->status !== 'pending') {
            return redirect()->route('driver.fuel.index')
                ->with('error', 'Only pending fuel requests can be edited.');
        }

        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'current_fuel_level' => 'required|numeric|min:0|max:100',
            'liters_requested' => 'required|numeric|min:1|max:200',
            'price_per_liter' => 'required|numeric|min:0',
            'reason' => 'nullable|string|max:500',
            'current_mileage' => 'nullable|numeric|min:0',
            'total_price' => 'nullable|numeric|min:0',
        ]);

        $fuelRequest->update([
            'car_id' => $request->car_id,
            'liters_requested' => $request->liters_requested,
            'reason' => $request->reason,
            'current_fuel_level' => $request->current_fuel_level,
            'current_mileage' => $request->current_mileage,
            'price_per_liter' => $request->price_per_liter,
            'total_price' => $request->total_price,
        ]);

        return redirect()->route('driver.fuel.index')
            ->with('success', 'Fuel request updated successfully!');
    }

    public function fuelRequestDestroy($id)
    {
        $driverId = Auth::guard('driver')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->firstOrFail();

        $fuelRequest->delete();

        return redirect()->route('driver.fuel.index')
            ->with('success', 'Fuel request deleted successfully!');
    }

    public function fuelRequestUploadReceipt(Request $request, $id)
    {
        $driverId = Auth::guard('driver')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->firstOrFail();

        // Only allow upload for approved or accepted requests
        if (!in_array($fuelRequest->status, ['approved', 'accepted'])) {
             return back()->with('error', 'Receipt can only be uploaded for approved or accepted fuel requests.');
        }

        $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('receipt')) {
            // Delete old receipt if exists
            if ($fuelRequest->receipt_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($fuelRequest->receipt_path);
            }
            
            $path = $request->file('receipt')->store('fuel_receipts', 'public');
            $fuelRequest->receipt_path = $path;
            $fuelRequest->status = 'completed'; // Mark as completed once receipt is uploaded
            $fuelRequest->fuel_given_date = now();
            $fuelRequest->save();

            return back()->with('success', 'Fuel receipt uploaded successfully!');
        }

        return back()->with('error', 'No file uploaded.');
    }

    public function fuelRequestExport(Request $request)
    {
        $type = $request->query('type', 'excel');
        $driverId = Auth::guard('driver')->id();

        // Get fuel requests with filters
        $query = FuelRequest::where('driver_id', $driverId)
            ->with(['car', 'driver']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('reason', 'like', '%'.$request->search.'%')
                  ->orWhereHas('car', function($carQuery) use ($request) {
                      $carQuery->where('name', 'like', '%'.$request->search.'%')
                               ->orWhere('plate_number', 'like', '%'.$request->search.'%');
                  });
            });
        }

        $fuelRequests = $query->latest()->get();

        if ($type === 'excel' || $type === 'csv') {
            $filename = "my_fuel_requests_" . date('Y-m-d_H-i') . ".csv";
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $columns = array('#', 'Date', 'Time', 'Car', 'Plate Number', 'Liters Requested', 'Reason', 'Status');

            $callback = function() use($fuelRequests, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                foreach ($fuelRequests as $index => $req) {
                    fputcsv($file, array(
                        $index + 1,
                        $req->created_at->format('M d, Y'),
                        $req->created_at->format('h:i A'),
                        $req->car->name ?? 'N/A',
                        $req->car->plate_number ?? 'N/A',
                        $req->liters_requested . ' L',
                        $req->reason,
                        ucfirst($req->status)
                    ));
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } elseif ($type === 'pdf' || $type === 'html' || $type === 'print') {
            return view('driver.fuel_requests_pdf', compact('fuelRequests'))->with('print', ($type == 'print'));
        }

        return redirect()->back();
    }

    public function fuelRequestPdf($id)
    {
        $driverId = Auth::guard('driver')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->with(['car', 'driver'])
            ->firstOrFail();

        return view('driver.fuel_request_single_pdf', compact('fuelRequest'));
    }

    public function trips()
    {
        $driverId = Auth::guard('driver')->id();
        
        $query = VehicleRequest::where('driver_id', $driverId)
            ->with(['departmentHead', 'employee', 'vehicle']);

        if (request('status')) {
            $query->where('trip_status', request('status'));
        }

        if (request('date')) {
            $query->whereDate('start_at', request('date'));
        }

        if (request('search')) {
            $query->whereHas('vehicle', function($q) {
                $q->where('name', 'like', '%'.request('search').'%')
                  ->orWhere('plate_number', 'like', '%'.request('search').'%');
            });
        }

        $trips = $query->latest()
            ->paginate(10);

        return view('driver.trips', compact('trips'));
    }

    public function destroyTrip($id)
    {
        $driverId = Auth::guard('driver')->id();
        $trip = VehicleRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->firstOrFail();

        $trip->delete();

        return redirect()->route('driver.trips')
            ->with('success', 'Trip deleted successfully!');
    }

    public function tripPdf($id)
    {
        $driverId = Auth::guard('driver')->id();
        $trip = VehicleRequest::where('id', $id)
            ->where('driver_id', $driverId)
            ->with(['vehicle', 'departmentHead', 'employee'])
            ->firstOrFail();

        return view('driver.trip_single_pdf', compact('trip'));
    }

    public function profile()
    {
        $driver = Auth::guard('driver')->user();
        return view('driver.profile', compact('driver'));
    }

    public function updateProfile(Request $request)
    {
        $driver = Auth::guard('driver')->user();

        $request->validate([
            'password' => 'nullable|confirmed|min:6',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $changed = false;

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($driver->profile_photo) {
                \App\Support\ProfilePhoto::delete($driver->profile_photo);
            }
            
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'drivers');
            $driver->profile_photo = $path;
            $changed = true;
        }

        if ($request->filled('password')) {
            $driver->password = Hash::make($request->password);
            $changed = true;
        }

        if ($changed) {
            $driver->save();
            return redirect()->back()->with('successMsg', 'Profile updated successfully!');
        }

        return redirect()->back()->with('infoMsg', 'No changes made.');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $driver = Auth::guard('driver')->user();
        $driver->update([
            'security_question' => $request->security_question,
            'security_answer' => Hash::make($request->security_answer),
        ]);

        return back()->with('successMsg', 'Security question updated successfully.');
    }

    public function startTrip(Request $request, $id, $type = 'vehicle')
    {
        if ($type == 'employee') {
            $trip = \App\Models\EmployeeRequest::findOrFail($id);
        } else {
            $trip = VehicleRequest::findOrFail($id);
        }
        
        if ($trip->driver_id != Auth::guard('driver')->id()) {
            if($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // 🛡️ AI CONCURRENCY VALIDATION
        // 1. Check if this specific trip is already started
        if ($trip->trip_status === 'started') {
            $msg = 'This trip has already been started.';
            return $request->ajax() ? response()->json(['success' => false, 'message' => $msg]) : redirect()->back()->with('error', $msg);
        }

        if ($trip->trip_status === 'finished' || $trip->status === 'completed') {
            $msg = 'This trip is already completed and cannot be started again.';
            return $request->ajax() ? response()->json(['success' => false, 'message' => $msg]) : redirect()->back()->with('error', $msg);
        }

        // 2. Check if the driver has ANY other active trip right now
        $activeVehicleTrip = VehicleRequest::where('driver_id', Auth::guard('driver')->id())
            ->where('trip_status', 'started')
            ->exists();
        
        $activeEmployeeTrip = \App\Models\EmployeeRequest::where('driver_id', Auth::guard('driver')->id())
            ->where('trip_status', 'started')
            ->exists();

        if ($activeVehicleTrip || $activeEmployeeTrip) {
            $msg = '🛑 SYSTEM ALERT: You cannot start a new trip because you already have an active mission in progress. Please finish your current trip first.';
            return $request->ajax() ? response()->json(['success' => false, 'message' => $msg]) : redirect()->back()->with('error', $msg);
        }

        // 3. Extra Guard: Check if the vehicle itself is already on another active mission
        if ($trip->vehicle_id) {
            $isCarBusy = VehicleRequest::where('vehicle_id', $trip->vehicle_id)
                ->where('trip_status', 'started')
                ->where('id', '!=', $trip->id)
                ->exists();
            
            if ($isCarBusy) {
                $msg = '❌ VEHICLE ERROR: This car is currently being used in another active mission by another driver.';
                return $request->ajax() ? response()->json(['success' => false, 'message' => $msg]) : redirect()->back()->with('error', $msg);
            }
        }

        $request->validate([
            'initial_fuel' => 'required|numeric|min:0|max:1000'
        ]);

        $trip->trip_status = 'started';
        $trip->trip_start_time = now();
        $trip->initial_fuel = $request->initial_fuel;
        $trip->save();

        // Mark driver as unavailable
        $driver = Auth::guard('driver')->user();
        $driver->available = false;
        $driver->save();

        // Mark car as NOT available (keep is_active=1 as it represents the car being in fleet)
        if ($trip->vehicle_id) {
            $car = \App\Models\Car::find($trip->vehicle_id);
            if ($car) {
                $car->is_available = false; // FIXED: was is_active
                $car->save();
            }
        }

        // Mark the 'trip_assigned' notification as read for this driver
        \App\Models\Notification::where('user_id', Auth::guard('driver')->id())
            ->where('user_type', 'App\Models\Driver')
            ->where('type', 'trip_assigned')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Notify Admin: Trip Started
        try {
            $admin = \App\Models\Admin::first();
            if($admin) {
                 \App\Helpers\NotificationHelper::create(
                    $admin->id,
                    'App\Models\Admin',
                    'trip_started',
                    "Trip STARTED: " . Auth::guard('driver')->user()->name . " to " . ($trip->end_location ?? $trip->destination ?? 'Unknown') . ".",
                    route('admin.status.index')
                 );
            }
        } catch (\Exception $e) {
            // Log error or ignore
        }

        if($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Trip started successfully!']);
        }
        return redirect()->back()->with('success', 'Trip started successfully!');
    }

    public function endTrip(Request $request, $id, $type = 'vehicle')
    {
        if ($type == 'employee') {
            $trip = \App\Models\EmployeeRequest::findOrFail($id);
        } else {
            $trip = VehicleRequest::findOrFail($id);
        }
        
        if ($trip->driver_id != Auth::guard('driver')->id()) {
            if($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $endTime = now();
        $startTime = \Carbon\Carbon::parse($trip->trip_start_time);
        $durationHours = $endTime->diffInRealMinutes($startTime) / 60;
        
        // Auto-Calculate Fuel: standard estimate (e.g., 8L per hour for idle/city traffic)
        $calculatedFuel = round(abs($durationHours) * 8, 2);

        $trip->trip_status = 'finished';
        $trip->status = 'completed'; 
        $trip->trip_end_time = $endTime;
        $trip->fuel_waste = $calculatedFuel; // Auto-calculated
        $trip->save();

        // Mark driver as available again
        $driver = Auth::guard('driver')->user();
        $driver->available = true;
        $driver->save();

        // Mark car as available again
        if ($trip->vehicle_id) {
            $car = \App\Models\Car::find($trip->vehicle_id);
            if ($car) {
                $car->is_available = true; // FIXED: was is_active
                $car->save();
            }
        }

        // Notify Admin
        try {
            $admin = \App\Models\Admin::first();
            if($admin) {
                 \App\Helpers\NotificationHelper::create(
                    $admin->id,
                    'App\Models\Admin',
                    'trip_completed',
                    "Trip COMPLETED: " . Auth::guard('driver')->user()->name . " returned. Duration: " . round($durationHours, 2) . "h. Fuel Used: " . $calculatedFuel . "L (Auto-Calc).",
                    route('admin.status.index')
                );
            }
        } catch (\Exception $e) {
            // Log error
        }

        if($request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => 'Trip completed! Fuel Usage: ' . $calculatedFuel . ' Liters (Auto-Calculated).'
            ]);
        }
        return redirect()->route('driver.dashboard')->with('success', 'Trip completed! Fuel Usage: ' . $calculatedFuel . ' Liters (Auto-Calculated).');
    }

    public function exportTrips(Request $request)
    {
        $type = $request->query('type', 'excel');
        $driverId = Auth::guard('driver')->id();
        
        $trips = VehicleRequest::where('driver_id', $driverId)
            ->with(['departmentHead', 'employee', 'vehicle', 'director'])
            ->latest()
            ->get();

        if ($type === 'excel' || $type === 'csv') {
            $filename = "my_trips_" . date('Y-m-d_H-i') . ($type === 'excel' ? '.xls' : '.csv');
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];
            
            $columns = array('Date', 'Start Time', 'End Time', 'Vehicle', 'Plate Number', 'Status', 'Duration (Hours)', 'Fuel Used (L)');
            
            $callback = function() use($trips, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                
                foreach ($trips as $trip) {
                    $start = $trip->start_at ? \Carbon\Carbon::parse($trip->start_at)->format('Y-m-d') : '-';
                    $startTime = $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->format('h:i A') : '-';
                    $endTime = $trip->trip_end_time ? \Carbon\Carbon::parse($trip->trip_end_time)->format('h:i A') : '-';
                    
                    $duration = '-';
                    if($trip->trip_start_time && $trip->trip_end_time) {
                        $s = \Carbon\Carbon::parse($trip->trip_start_time);
                        $e = \Carbon\Carbon::parse($trip->trip_end_time);
                        $duration = $e->diffInHours($s) . 'h ' . ($e->diffInMinutes($s) % 60) . 'm';
                    }
                    
                    fputcsv($file, array(
                        $start,
                        $startTime,
                        $endTime,
                        $trip->vehicle->name ?? 'N/A',
                        $trip->vehicle->plate_number ?? 'N/A',
                        ucfirst($trip->trip_status),
                        $duration,
                        $trip->fuel_waste ?? '-'
                    ));
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        } elseif ($type === 'pdf' || $type === 'html' || $type === 'print') {
            return view('driver.trips_print', compact('trips'))->with('print', ($type == 'print'));
        }
        
        return redirect()->back();
    }
    public function exportAssignedWork(Request $request, $type)
    {
        $driverId = Auth::guard('driver')->id();

        $vRequests = VehicleRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereIn('trip_status', ['not_started', 'started', 'scheduled', 'pending'])
                      ->orWhereNull('trip_status');
            })
            ->with(['departmentHead', 'employee', 'vehicle'])
            ->latest()
            ->get();

        foreach($vRequests as $req) {
            $req->request_type = 'vehicle';
        }

        $eRequests = \App\Models\EmployeeRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereIn('trip_status', ['not_started', 'started', 'scheduled', 'pending'])
                      ->orWhereNull('trip_status');
            })
            ->with(['employee', 'vehicle'])
            ->latest()
            ->get();

        foreach($eRequests as $req) {
            $req->request_type = 'employee';
        }

        $requests = $vRequests->concat($eRequests)->sortByDesc('created_at');

        if ($type === 'excel' || $type === 'csv') {
            $filename = "assigned_work_" . date('Y-m-d_H-i') . ".csv";
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];
            
            $columns = array('Requester', 'Type', 'From', 'To', 'Date', 'Vehicle', 'Plate Number', 'Purpose');
            
            $callback = function() use($requests, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                
                foreach ($requests as $req) {
                    $requester = $req->departmentHead->name ?? ($req->employee->name ?? 'N/A');
                    $type = $req->departmentHead ? 'Dept. Head' : 'Employee';
                    $date = $req->start_at ? \Carbon\Carbon::parse($req->start_at)->format('Y-m-d') : 'N/A';
                    
                    fputcsv($file, array(
                        $requester,
                        $type,
                        $req->start_location,
                        $req->end_location,
                        $date,
                        $req->vehicle->name ?? 'N/A',
                        $req->vehicle->plate_number ?? 'N/A',
                        $req->purpose
                    ));
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        } elseif ($type === 'pdf') {
            return view('driver.assigned_work_print', compact('requests'));
        }
        
        return redirect()->back();
    }
    public function reports(Request $request)
    {
        $driverId = Auth::guard('driver')->id();
        
        $query = VehicleRequest::where('driver_id', $driverId)
            ->with(['vehicle', 'employee', 'departmentHead']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('trip_status')) {
            $query->where('trip_status', $request->trip_status);
        }

        $trips = $query->latest()->get();

        $stats = [
            'total_trips' => VehicleRequest::where('driver_id', $driverId)->count(),
            'completed' => VehicleRequest::where('driver_id', $driverId)->where('trip_status', 'completed')->count(),
            'total_fuel' => FuelRequest::where('driver_id', $driverId)->where('status', 'completed')->sum('liters_requested'),
            'filtered_count' => $trips->count(),
        ];

        return view('driver.reports.index', compact('trips', 'stats'));
    }
}
