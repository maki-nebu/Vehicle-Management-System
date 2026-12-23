<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

/**
 * Save to: app/Http/Controllers/Api/DriverController.php
 */
class DriverController extends Controller
{
    /**
     * Get driver dashboard statistics
     */
    public function dashboard($id)
    {
        $driver = Driver::findOrFail($id);

        // Get statistics (adjust table names based on your database)
        $stats = [
            'assigned_trips' => 3, // TODO: Count from trips table
            'active_routes' => 1,   // TODO: Count from trips table where status = active
            'completed_trips' => 12, // TODO: Count from trips table where status = completed
            'total_distance' => 1250, // TODO: Sum from trips table
            'fuel_requests_pending' => 0, // TODO: Count from fuel_requests table
        ];

        return response()->json([
            'driver' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'license_number' => $driver->license_number,
                'license_category' => $driver->license_category,
                'company_name' => $driver->company_name,
                'available' => $driver->available ?? true,
                'assigned_car_id' => $driver->assigned_car_id,
            ],
            'stats' => $stats,
        ]);
    }

    /**
     * Get driver profile
     */
    public function show($id)
    {
        $driver = Driver::findOrFail($id);

        return response()->json([
            'id' => $driver->id,
            'name' => $driver->name,
            'email' => $driver->email,
            'phone' => $driver->phone,
            'license_number' => $driver->license_number,
            'license_category' => $driver->license_category,
            'license_stage' => $driver->license_stage,
            'gender' => $driver->gender,
            'company_name' => $driver->company_name,
            'available' => $driver->available ?? true,
            'assigned_car_id' => $driver->assigned_car_id,
        ]);
    }

    /**
     * Update driver profile
     */
    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|unique:drivers,email,' . $id,
            'available' => 'sometimes|boolean',
        ]);

        $driver->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $driver,
        ]);
    }

    /**
     * Upload driver avatar
     */
    public function uploadAvatar(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $driver->update(['avatar' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Avatar uploaded successfully',
                'avatar_url' => asset('storage/' . $path),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded',
        ], 400);
    }
}
