<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FuelRequest;
use Illuminate\Http\Request;

/**
 * Save to: app/Http/Controllers/Api/FuelRequestController.php
 */
class FuelRequestController extends Controller
{
    /**
     * Submit new fuel request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'car_id' => 'required|exists:cars,id',
            'car_name' => 'required|string',
            'car_code' => 'required|string',
            'current_fuel_level' => 'required|integer|min:0|max:100',
            'current_mileage' => 'nullable|integer',
            'liters' => 'required|numeric|min:0',
            'price_per_liter' => 'required|numeric|min:0',
            'total_price' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $fuelRequest = FuelRequest::create([
            'driver_id' => $validated['driver_id'],
            'car_id' => $validated['car_id'],
            'car_name' => $validated['car_name'],
            'car_code' => $validated['car_code'],
            'current_fuel_level' => $validated['current_fuel_level'],
            'current_mileage' => $validated['current_mileage'] ?? 0,
            'liters' => $validated['liters'],
            'price_per_liter' => $validated['price_per_liter'],
            'total_price' => $validated['total_price'],
            'reason' => $validated['reason'],
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Fuel request submitted successfully',
            'data' => $fuelRequest,
        ], 201);
    }

    /**
     * Get driver's fuel requests
     */
    public function driverRequests($driverId)
    {
        $requests = FuelRequest::where('driver_id', $driverId)
            ->orderBy('requested_at', 'desc')
            ->get();

        return response()->json($requests);
    }

    /**
     * Get single fuel request
     */
    public function show($id)
    {
        $request = FuelRequest::findOrFail($id);
        return response()->json($request);
    }

    /**
     * Update fuel request
     */
    public function update(Request $request, $id)
    {
        $fuelRequest = FuelRequest::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|in:pending,approved,rejected,completed',
            'reason' => 'sometimes|string|nullable',
        ]);

        $fuelRequest->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Fuel request updated successfully',
            'data' => $fuelRequest,
        ]);
    }

    /**
     * Delete fuel request
     */
    public function destroy($id)
    {
        $fuelRequest = FuelRequest::findOrFail($id);
        $fuelRequest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Fuel request deleted successfully',
        ]);
    }
}
