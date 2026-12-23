<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| API Routes for Driver Mobile App
|--------------------------------------------------------------------------
*/

// Health check endpoint - test if server is running
Route::get('/health', function() {
    return response()->json([
        'status' => 'ok',
        'message' => 'Server is running',
        'time' => now()
    ]);
});

// Login endpoint - authenticate driver
Route::post('/login', function(Request $request) {
    // Validate incoming request
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Find driver in database
    $driver = DB::table('drivers')
        ->where('email', $request->email)
        ->first();

    // Check if driver exists and password matches
    if (!$driver || !Hash::check($request->password, $driver->password)) {
        return response()->json([
            'message' => 'Invalid email or password'
        ], 401);
    }

    // Check if driver is available
    if ($driver->available == 0) {
        return response()->json([
            'message' => 'Driver account is currently unavailable'
        ], 403);
    }

    // Return driver data with success
    return response()->json([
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
        'profile_photo' => $driver->profile_photo ? asset('storage/' . $driver->profile_photo) : null,
        'available' => $driver->available,
        'assigned_car_id' => $driver->assigned_car_id,
        'token' => 'token_' . $driver->id . '_' . time(),
    ], 200);
});
