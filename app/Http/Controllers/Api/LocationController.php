<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

/**
 * Save to: app/Http/Controllers/Api/LocationController.php
 */
class LocationController extends Controller
{
    /**
     * Store GPS location update
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed' => 'nullable|numeric',
            'heading' => 'nullable|numeric',
            'accuracy' => 'nullable|numeric',
            'trip_id' => 'nullable|exists:trips,id',
            'recorded_at' => 'nullable|date',
        ]);

        $location = DriverLocation::create([
            'driver_id' => $validated['driver_id'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'speed' => $validated['speed'] ?? 0,
            'heading' => $validated['heading'] ?? 0,
            'accuracy' => $validated['accuracy'] ?? 0,
            'trip_id' => $validated['trip_id'] ?? null,
            'recorded_at' => $validated['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => $location,
        ], 201);
    }

    /**
     * Get driver's location history
     */
    public function driverLocations($driverId)
    {
        $locations = DriverLocation::where('driver_id', $driverId)
            ->orderBy('recorded_at', 'desc')
            ->limit(100)
            ->get();

        return response()->json($locations);
    }

    /**
     * Get driver's current location (latest)
     */
    public function currentLocation($driverId)
    {
        $location = DriverLocation::where('driver_id', $driverId)
            ->orderBy('recorded_at', 'desc')
            ->first();

        if (!$location) {
            return response()->json([
                'message' => 'No location data found',
            ], 404);
        }

        return response()->json($location);
    }
}
