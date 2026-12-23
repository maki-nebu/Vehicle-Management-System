<?php

// Add this to your Laravel routes/api.php file

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Driver Location Tracking API
|--------------------------------------------------------------------------
*/

// Store driver location
Route::post('/driver-locations', function(Request $request) {
    $request->validate([
        'driver_id' => 'required|integer',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'speed' => 'nullable|numeric',
        'heading' => 'nullable|numeric',
        'accuracy' => 'nullable|numeric',
        'trip_id' => 'nullable|integer',
        'recorded_at' => 'required|date',
    ]);

    // Insert location into database
    $locationId = DB::table('driver_locations')->insertGetId([
        'driver_id' => $request->driver_id,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'speed' => $request->speed ?? 0,
        'heading' => $request->heading ?? 0,
        'accuracy' => $request->accuracy ?? 0,
        'trip_id' => $request->trip_id,
        'recorded_at' => $request->recorded_at,
        'created_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Location stored successfully',
        'location_id' => $locationId,
    ], 201);
});

// Get driver's location history
Route::get('/driver-locations/{driverId}', function($driverId) {
    $locations = DB::table('driver_locations')
        ->where('driver_id', $driverId)
        ->orderBy('recorded_at', 'desc')
        ->limit(100)
        ->get();

    return response()->json([
        'success' => true,
        'locations' => $locations,
    ]);
});

// Get driver's latest location
Route::get('/driver-locations/{driverId}/latest', function($driverId) {
    $location = DB::table('driver_locations')
        ->where('driver_id', $driverId)
        ->orderBy('recorded_at', 'desc')
        ->first();

    if (!$location) {
        return response()->json([
            'success' => false,
            'message' => 'No location found',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'location' => $location,
    ]);
});

// Get all active drivers with their latest locations
Route::get('/active-drivers', function() {
    $activeDrivers = DB::table('drivers')
        ->join(DB::raw('(SELECT driver_id, MAX(recorded_at) as last_update 
                        FROM driver_locations 
                        GROUP BY driver_id) as latest_locations'),
              'drivers.id', '=', 'latest_locations.driver_id')
        ->join('driver_locations', function($join) {
            $join->on('drivers.id', '=', 'driver_locations.driver_id')
                 ->on('latest_locations.last_update', '=', 'driver_locations.recorded_at');
        })
        ->where('drivers.available', 1)
        ->where('driver_locations.recorded_at', '>=', now()->subMinutes(10))
        ->select(
            'drivers.id',
            'drivers.name',
            'drivers.email',
            'drivers.phone',
            'drivers.assigned_car_id',
            'driver_locations.latitude',
            'driver_locations.longitude',
            'driver_locations.speed',
            'driver_locations.recorded_at'
        )
        ->get();

    return response()->json([
        'success' => true,
        'active_drivers' => $activeDrivers,
        'count' => $activeDrivers->count(),
    ]);
});
