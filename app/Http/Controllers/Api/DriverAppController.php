<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VehicleRequest;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DriverAppController extends Controller
{
    public function dashboard(Request $request)
    {
        $driverId = $request->user()->id;

        $assignedTripsCount = VehicleRequest::where('driver_id', $driverId)->where('status', 'approved')->count();
        $completedTripsCount = VehicleRequest::where('driver_id', $driverId)->where('trip_status', 'completed')->count();
        
        $currentAssignments = VehicleRequest::where('driver_id', $driverId)
            ->where('status', 'approved')
            ->with(['vehicle', 'employee'])
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'stats' => [
                'assigned' => $assignedTripsCount,
                'completed' => $completedTripsCount,
            ],
            'pending_jobs' => $currentAssignments
        ]);
    }

    public function startJob(Request $request, $id)
    {
        $trip = VehicleRequest::findOrFail($id);
        
        if ($trip->driver_id != $request->user()->id || $trip->trip_status == 'started') {
            return response()->json(['message' => 'Unauthorized or already started'], 403);
        }

        $trip->trip_status = 'started';
        $trip->trip_start_time = now();
        $trip->save();

        if ($trip->vehicle_id) {
            Car::where('id', $trip->vehicle_id)->update(['is_available' => false]);
        }

        return response()->json(['message' => 'Trip started securely.']);
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'vehicle_request_id' => 'required|exists:vehicle_requests,id'
        ]);

        DB::table('driver_locations')->insert([
            'driver_id' => $request->user()->id,
            'vehicle_request_id' => $request->vehicle_request_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function stopJob(Request $request, $id)
    {
        $trip = VehicleRequest::findOrFail($id);
        
        $trip->trip_status = 'completed';
        $trip->status = 'completed';
        $trip->trip_end_time = now();
        $trip->save();

        if ($trip->vehicle_id) {
            Car::where('id', $trip->vehicle_id)->update(['is_available' => true]);
        }

        return response()->json(['message' => 'Trip completed and vehicle released.']);
    }
}
