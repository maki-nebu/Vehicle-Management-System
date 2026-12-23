<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Driver;
use App\Models\VehicleRequest;
use App\Models\EmployeeRequest;
use App\Models\FuelRequest;
use App\Models\Car;
use App\Models\Complaint;
use App\Models\Report;

class DriverApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $driver = Driver::where('email', $request->email)->first();

        if (!$driver || !Hash::check($request->password, $driver->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $driver->createToken('driver_token')->plainTextToken;

        // Convert profile_photo to full URL if it exists
        $profilePhotoUrl = null;
        if ($driver->profile_photo) {
            if (strpos($driver->profile_photo, 'http') === 0) {
                $profilePhotoUrl = $driver->profile_photo;
            } else {
                $profilePhotoUrl = asset('storage/' . $driver->profile_photo);
            }
        }

        return response()->json([
            'token' => $token,
            'driver' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'phone_numbers' => $driver->phone_numbers,
                'license_number' => $driver->license_number,
                'license_category' => $driver->license_category,
                'license_stage' => $driver->license_stage,
                'gender' => $driver->gender,
                'company_name' => $driver->company_name,
                'profile_photo' => $profilePhotoUrl,
                'available' => $driver->available,
                'assigned_car_id' => $driver->assigned_car_id,
            ]
        ]);
    }

    public function dashboard(Request $request)
    {
        $driverId = $request->user()->id;

        $assignedVR = VehicleRequest::where('driver_id', $driverId)->where('status', 'approved')->count();
        $assignedER = EmployeeRequest::where('driver_id', $driverId)->where('status', 'approved')->count();
        $assignedTrips = $assignedVR + $assignedER;

        $completedVR = VehicleRequest::where('driver_id', $driverId)->where('trip_status', 'finished')->count();
        $completedER = EmployeeRequest::where('driver_id', $driverId)->where('trip_status', 'finished')->count();
        $completedTrips = $completedVR + $completedER;

        $totalVR = VehicleRequest::where('driver_id', $driverId)->count();
        $totalER = EmployeeRequest::where('driver_id', $driverId)->count();
        $totalTrips = $totalVR + $totalER;
        
        try {
            $pendingFuel = FuelRequest::where('driver_id', $driverId)->where('status', 'pending')->count();
        } catch (\Exception $e) {
            $pendingFuel = 0;
        }

        $safetyScore = 92;
        if ($totalTrips > 0) {
            $completionRate = ($completedTrips / $totalTrips) * 100;
            $safetyScore = round($completionRate * 0.9 + 10);
        }
        $safetyScore = min(100, max(60, $safetyScore));

        $vRequests = VehicleRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->with(['departmentHead', 'employee', 'vehicle'])
            ->latest()
            ->get()->map(function($item) {
                $item->job_type = 'vehicle';
                $item->unique_job_id = 'v_' . $item->id;
                return $item;
            });

        $eRequests = EmployeeRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->with(['employee', 'vehicle'])
            ->latest()
            ->get()->map(function($item) {
                $item->job_type = 'employee';
                $item->unique_job_id = 'e_' . $item->id;
                return $item;
            });

        $requests = $vRequests->concat($eRequests)->sortByDesc('created_at')->values();
        $cars = Car::where('is_active', true)->select('id', 'name', 'plate_number')->get();

        return response()->json([
            'assigned_trips' => $assignedTrips,
            'completed_trips' => $completedTrips,
            'pending_fuel' => $pendingFuel,
            'total_trips' => $totalTrips,
            'safety_score' => $safetyScore,
            'pending_jobs' => $requests,
            'cars' => $cars
        ]);
    }

    public function startJob(Request $request, $id)
    {
        $realId = substr($id, 2);
        
        if (strpos($id, 'v_') === 0) {
            $trip = VehicleRequest::find($realId);
        } else {
            $trip = EmployeeRequest::find($realId);
        }
        
        if (!$trip || $trip->driver_id != $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trip->trip_status = 'started';
        $trip->trip_start_time = now();
        $trip->save();

        return response()->json(['message' => 'Job started successfully']);
    }

    public function stopJob(Request $request, $id)
    {
        $realId = substr($id, 2);
        
        if (strpos($id, 'v_') === 0) {
            $trip = VehicleRequest::find($realId);
        } else {
            $trip = EmployeeRequest::find($realId);
        }
        
        if (!$trip || $trip->driver_id != $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $trip->trip_status = 'finished';
        $trip->trip_end_time = now();
        // $trip->status = 'completed'; // DON'T DO THIS. 'status' is separate from 'trip_status' in the real DB. Let web handle completion status.
        $trip->save();

        return response()->json(['message' => 'Job stopped successfully']);
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'vehicle_request_id' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        
        // Handle new string IDs (e.g. v_1 or e_1) or fallback to raw int
        $jobId = $request->vehicle_request_id;
        $realId = $jobId;
        if (is_string($jobId) && strpos($jobId, '_') !== false) {
            $realId = substr($jobId, 2);
        }

        \App\Models\DriverLocation::create([
            'driver_id' => $request->user()->id,
            'vehicle_request_id' => $realId,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json(['message' => 'Location logged successfully']);
    }

    public function fuelRequests(Request $request)
    {
        $driverId = $request->user()->id;
        $fuelRequests = FuelRequest::where('driver_id', $driverId)->with('car')->latest()->get();
        return response()->json(['fuel_requests' => $fuelRequests]);
    }

    public function storeFuelRequest(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'liters_requested' => 'required|numeric|min:1',
            'price_per_liter' => 'required|numeric|min:0',
            'current_fuel_level' => 'required|numeric|min:0|max:100',
        ]);

        $fuelRequest = FuelRequest::create([
            'driver_id' => $request->user()->id,
            'car_id' => $request->car_id,
            'liters_requested' => $request->liters_requested,
            'price_per_liter' => $request->price_per_liter,
            'current_fuel_level' => $request->current_fuel_level,
            'reason' => $request->reason ?? 'Fuel refill request from mobile app',
            'total_price' => $request->liters_requested * $request->price_per_liter,
            'status' => 'pending',
            'company_name' => $request->user()->company_name ?? 'Default Company',
        ]);

        return response()->json(['message' => 'Fuel request created successfully', 'fuel_request' => $fuelRequest]);
    }

    public function trips(Request $request)
    {
        $driverId = $request->user()->id;
        $trips = VehicleRequest::where('driver_id', $driverId)->with('vehicle')->latest()->get();
        return response()->json(['trips' => $trips]);
    }

    public function complaints(Request $request)
    {
        $driverId = $request->user()->id;
        $complaints = Complaint::where('submitted_by', $driverId)->latest()->get();
        return response()->json(['complaints' => $complaints]);
    }

    public function storeComplaint(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $complaint = Complaint::create([
            'title' => $request->title,
            'description' => $request->description,
            'submitted_by' => $request->user()->id,
            'user_role' => 'driver',
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Complaint submitted successfully', 'complaint' => $complaint]);
    }

    public function reports(Request $request)
    {
        $driverId = $request->user()->id;
        $reports = Report::where('generated_by', $driverId)->latest()->get();
        return response()->json(['reports' => $reports]);
    }

    public function profile(Request $request)
    {
        return response()->json(['driver' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $driver = $request->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'password' => 'nullable|min:6',
        ]);

        $driver->name = $request->name;
        if ($request->filled('phone')) {
            $driver->phone = $request->phone;
        }
        if ($request->filled('password')) {
            $driver->password = Hash::make($request->password);
        }
        $driver->save();

        return response()->json(['message' => 'Profile updated successfully', 'driver' => $driver]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
