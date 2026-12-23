<?php

/*
|--------------------------------------------------------------------------
| SIMPLE API ROUTES - Add to routes/api.php
|--------------------------------------------------------------------------
| 
| INSTRUCTIONS:
| 1. Open: routes/api.php in your Laravel project
| 2. Add this code at the bottom of the file
| 3. Save and done!
|
*/

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Driver;

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'VMS API is running',
        'timestamp' => now()
    ]);
});

// Driver login - Mobile app
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Find driver
    $driver = DB::table('drivers')->where('email', $request->email)->first();

    if (!$driver || !Hash::check($request->password, $driver->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Generate simple token
    $token = bin2hex(random_bytes(32));

    // Return driver data
    return response()->json([
        'id' => $driver->id,
        'name' => $driver->name,
        'email' => $driver->email,
        'phone' => $driver->phone ?? '',
        'license_number' => $driver->license_number ?? '',
        'license_category' => $driver->license_category ?? '',
        'license_stage' => $driver->license_stage ?? 1,
        'gender' => $driver->gender ?? '',
        'company_name' => $driver->company_name ?? '',
        'available' => $driver->available ?? true,
        'assigned_car_id' => $driver->assigned_car_id ?? null,
        'token' => $token,
    ]);
});

// Driver forgot password - POST /api/mobile/forgot-password or /api/forgot-password
Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
    ]);

    try {
        $driver = DB::table('drivers')->where('email', $request->email)->first();

        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'No driver account found with this email address.'
            ], 404);
        }

        // Generate 6-digit verification code
        $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        if (!DB::getSchemaBuilder()->hasTable('password_resets')) {
            DB::statement("
                CREATE TABLE IF NOT EXISTS password_resets (
                    email VARCHAR(255) NOT NULL,
                    token VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP NULL,
                    INDEX idx_email (email)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }

        DB::table('password_resets')->where('email', $request->email)->delete();
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => Hash::make($code),
            'created_at' => now(),
        ]);

        // Send email using SMTP
        Mail::raw(
            "Hello {$driver->name},\n\nWe received a request to reset your password for the VMS Driver Application.\n\nYour 6-digit verification code is:\n\n   {$code}\n\nThis code will expire in 60 minutes.\n\nIf you did not make this request, you can safely ignore this email.\n\nBest regards,\nVehicle System",
            function ($message) use ($request, $driver) {
                $message->to($request->email, $driver->name ?? 'Driver')
                    ->subject('Password Reset Code - Vehicle System');
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'A verification code has been sent to ' . $request->email,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send reset email: ' . $e->getMessage()
        ], 500);
    }
});

// Driver reset password - POST /api/mobile/reset-password or /api/reset-password
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'code' => 'required|string',
        'password' => 'required|string|min:6',
    ]);

    try {
        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$resetRecord) {
            return response()->json([
                'success' => false,
                'message' => 'No reset code requested for this email. Please request a new code.'
            ], 400);
        }

        if (!Hash::check($request->code, $resetRecord->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code. Please check your email and try again.'
            ], 422);
        }

        if (\Carbon\Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code has expired. Please request a new one.'
            ], 422);
        }

        DB::table('drivers')
            ->where('email', $request->email)
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now(),
            ]);

        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully! You can now log in.'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to reset password: ' . $e->getMessage()
        ], 500);
    }
});

// Get driver vehicles
Route::get('/drivers/{id}/vehicles', function ($id) {
    $driver = DB::table('drivers')->where('id', $id)->first();
    
    if (!$driver) {
        return response()->json(['message' => 'Driver not found'], 404);
    }

    $vehicles = [];
    
    // Get assigned vehicle if exists
    if ($driver->assigned_car_id) {
        $car = DB::table('cars')->where('id', $driver->assigned_car_id)->first();
        if ($car) {
            $vehicles[] = [
                'id' => $car->id,
                'name' => $car->name ?? ($car->make . ' ' . $car->model),
                'code' => $car->plate_number ?? $car->code ?? 'N/A',
            ];
        }
    }

    // If no assigned vehicle, return all cars
    if (empty($vehicles)) {
        $allCars = DB::table('cars')->limit(10)->get();
        foreach ($allCars as $car) {
            $vehicles[] = [
                'id' => $car->id,
                'name' => $car->name ?? ($car->make . ' ' . $car->model),
                'code' => $car->plate_number ?? $car->code ?? 'N/A',
            ];
        }
    }

    return response()->json($vehicles);
});

// Submit fuel request
Route::post('/fuel-requests', function (Request $request) {
    $validated = $request->validate([
        'driver_id' => 'required|integer',
        'car_id' => 'required|integer',
        'car_name' => 'required|string',
        'car_code' => 'required|string',
        'current_fuel_level' => 'required|integer',
        'current_mileage' => 'nullable|integer',
        'liters' => 'required|numeric',
        'price_per_liter' => 'required|numeric',
        'total_price' => 'required|numeric',
        'reason' => 'nullable|string',
    ]);

    // Check if fuel_requests table exists
    if (!DB::getSchemaBuilder()->hasTable('fuel_requests')) {
        // Create table on the fly
        DB::statement("
            CREATE TABLE IF NOT EXISTS fuel_requests (
                id INT AUTO_INCREMENT PRIMARY KEY,
                driver_id INT NOT NULL,
                car_id INT NOT NULL,
                car_name VARCHAR(255),
                car_code VARCHAR(255),
                current_fuel_level INT,
                current_mileage INT,
                liters DECIMAL(10,2),
                price_per_liter DECIMAL(10,2),
                total_price DECIMAL(10,2),
                reason TEXT,
                status VARCHAR(50) DEFAULT 'pending',
                requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
    }

    // Insert fuel request
    $id = DB::table('fuel_requests')->insertGetId([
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
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Fuel request submitted successfully',
        'data' => ['id' => $id],
    ], 201);
});

// Get driver fuel requests
Route::get('/drivers/{id}/fuel-requests', function ($id) {
    if (!DB::getSchemaBuilder()->hasTable('fuel_requests')) {
        return response()->json([]);
    }

    $requests = DB::table('fuel_requests')
        ->where('driver_id', $id)
        ->orderBy('requested_at', 'desc')
        ->get();

    return response()->json($requests);
});

// Save GPS location
Route::post('/driver-locations', function (Request $request) {
    $validated = $request->validate([
        'driver_id' => 'required|integer',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'speed' => 'nullable|numeric',
        'heading' => 'nullable|numeric',
        'accuracy' => 'nullable|numeric',
    ]);

    // Check if table exists
    if (DB::getSchemaBuilder()->hasTable('driver_locations')) {
        DB::table('driver_locations')->insert([
            'driver_id' => $validated['driver_id'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'speed' => $validated['speed'] ?? 0,
            'heading' => $validated['heading'] ?? 0,
            'accuracy' => $validated['accuracy'] ?? 0,
            'recorded_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Location saved'], 201);
    }

    return response()->json(['success' => false, 'message' => 'Table not found'], 404);
});
