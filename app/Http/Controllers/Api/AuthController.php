<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Driver;

/**
 * Save to: app/Http/Controllers/Api/AuthController.php
 */
class AuthController extends Controller
{
    /**
     * Driver login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Find driver by email
        $driver = Driver::where('email', $request->email)->first();

        if (!$driver || !Hash::check($request->password, $driver->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        // Create token
        $token = $driver->createToken('driver-app')->plainTextToken;

        // Return driver data with token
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
            'token' => $token,
        ], 200);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        $driver = $request->user();

        return response()->json([
            'id' => $driver->id,
            'name' => $driver->name,
            'email' => $driver->email,
            'phone' => $driver->phone,
            'license_number' => $driver->license_number,
            'license_category' => $driver->license_category,
            'gender' => $driver->gender,
            'company_name' => $driver->company_name,
            'available' => $driver->available ?? true,
            'assigned_car_id' => $driver->assigned_car_id,
        ], 200);
    }

    /**
     * Logout (revoke token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ], 200);
    }
}
