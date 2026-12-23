<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Api\DriverMobileController;

// Health check
Route::get('/health', function() {
    return response()->json(['status' => 'ok']);
});

// Flutter driver app. Same trips, fuel, complaints, and profile as the web driver portal.
Route::post('/driver/login', [DriverMobileController::class, 'login']);
Route::get('/driver/{id}/dashboard', [DriverMobileController::class, 'dashboard']);
Route::get('/driver/{id}/assigned-trips', [DriverMobileController::class, 'assignedTrips']);
Route::get('/driver/{id}/active-trip', [DriverMobileController::class, 'activeTrip']);
Route::get('/driver/{id}/trip-history', [DriverMobileController::class, 'tripHistory']);
Route::post('/driver/{id}/trip/{tripId}/start', [DriverMobileController::class, 'startTrip']);
Route::post('/driver/{id}/trip/{tripId}/end', [DriverMobileController::class, 'endTrip']);
Route::get('/driver/{id}/notifications', [DriverMobileController::class, 'notifications']);
Route::post('/driver/{id}/notifications/mark-read', [DriverMobileController::class, 'markNotificationsRead']);
Route::get('/driver/{id}/profile', [DriverMobileController::class, 'profile']);
Route::post('/driver/{id}/profile/update', [DriverMobileController::class, 'updateProfile']);
Route::get('/driver/{id}/fuel-requests', [DriverMobileController::class, 'fuelRequests']);
Route::post('/driver/{id}/fuel-request', [DriverMobileController::class, 'storeFuel']);
Route::put('/driver/{id}/fuel-request/{requestId}', [DriverMobileController::class, 'updateFuel']);
Route::delete('/driver/{id}/fuel-request/{requestId}', [DriverMobileController::class, 'deleteFuel']);
Route::get('/driver/{id}/complaints', [DriverMobileController::class, 'complaints']);
Route::post('/driver/{id}/complaint', [DriverMobileController::class, 'storeComplaint']);
Route::post('/driver/{id}/update-location', [DriverMobileController::class, 'updateLocation']);

// Login
Route::post('/login', function(Request $request) {
    $driver = DB::table('drivers')
        ->where('email', $request->email)
        ->first();

    if (!$driver || !Hash::check($request->password, $driver->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    return response()->json([
        'id' => $driver->id,
        'name' => $driver->name,
        'email' => $driver->email,
        'phone' => $driver->phone,
        'license_number' => $driver->license_number,
        'company_name' => $driver->company_name,
        'available' => $driver->available,
        'assigned_car_id' => $driver->assigned_car_id,
        'token' => 'token_' . $driver->id,
    ]);
});

/*
|--------------------------------------------------------------------------
| MOBILE APP API ROUTES
|--------------------------------------------------------------------------
| All mobile app routes use /mobile prefix to separate from website API
*/

Route::prefix('mobile')->group(function () {

    // Health check for mobile app
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'VMS Mobile API is running',
            'timestamp' => now(),
            'database' => config('database.connections.mysql.database')
        ]);
    });

    // Mobile app login
    Route::post('/login', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $driver = DB::table('drivers')->where('email', $request->email)->first();

            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 401);
            }

            if (!Hash::check($request->password, $driver->password)) {
                return response()->json(['message' => 'Invalid password'], 401);
            }

            $token = 'mobile_' . bin2hex(random_bytes(32));

            // Build profile photo URL if it exists
            $profilePhotoUrl = null;
            if (!empty($driver->profile_photo)) {
                // Check if it's already a full URL
                if (strpos($driver->profile_photo, 'http') === 0) {
                    $profilePhotoUrl = $driver->profile_photo;
                } else {
                    // Convert relative path to full URL using Laravel asset() helper
                    $profilePhotoUrl = asset('storage/' . $driver->profile_photo);
                }
            }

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
                'profile_photo' => $profilePhotoUrl,
                'available' => isset($driver->available) ? (bool)$driver->available : true,
                'assigned_car_id' => $driver->assigned_car_id ?? null,
                'token' => $token,
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Login error: ' . $e->getMessage()], 500);
        }
    });

    // Driver forgot password - POST /api/mobile/forgot-password
    Route::post('/forgot-password', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
        ]);

        $inputEmail = strtolower(trim($request->email));

        try {
            // 1. Search drivers table (exact or contains)
            $driver = DB::table('drivers')
                ->whereRaw('LOWER(TRIM(email)) = ?', [$inputEmail])
                ->first();

            if (!$driver) {
                $driver = DB::table('drivers')
                    ->whereRaw('LOWER(TRIM(email)) LIKE ?', ['%' . $inputEmail . '%'])
                    ->first();
            }

            // 2. Search users table if not found in drivers
            if (!$driver && DB::getSchemaBuilder()->hasTable('users')) {
                $driver = DB::table('users')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$inputEmail])
                    ->first();

                if (!$driver) {
                    $driver = DB::table('users')
                        ->whereRaw('LOWER(TRIM(email)) LIKE ?', ['%' . $inputEmail . '%'])
                        ->first();
                }
            }

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'No driver account found matching "' . $request->email . '".'
                ], 404);
            }

            $targetEmail = $driver->email;

            // Generate 6-digit verification code
            $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

            // Ensure password_resets table exists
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

            // Save reset code for both target email and input email
            DB::table('password_resets')
                ->where('email', $targetEmail)
                ->orWhere('email', $inputEmail)
                ->delete();

            DB::table('password_resets')->insert([
                [
                    'email' => $targetEmail,
                    'token' => Hash::make($code),
                    'created_at' => now(),
                ],
                [
                    'email' => $inputEmail,
                    'token' => Hash::make($code),
                    'created_at' => now(),
                ]
            ]);

            // Dynamically set SMTP configuration from user credentials
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => 'smtp.gmail.com',
                'mail.mailers.smtp.port' => 587,
                'mail.mailers.smtp.encryption' => 'tls',
                'mail.mailers.smtp.username' => 'vehiclesystem1@gmail.com',
                'mail.mailers.smtp.password' => 'bahuvayjhbpcobzp',
                'mail.mailers.smtp.timeout' => 20,
                'mail.mailers.smtp.stream' => [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                    ],
                ],
                'mail.from.address' => 'vehiclesystem1@gmail.com',
                'mail.from.name' => 'Vehicle System',
            ]);
            app()->forgetInstance('mail.manager');

            // Send email using SMTP to driver's email address
            Mail::raw(
                "Hello {$driver->name},\n\nWe received a request to reset your password for the VMS Driver Application.\n\nYour 6-digit verification code is:\n\n   {$code}\n\nThis code will expire in 60 minutes.\n\nIf you did not make this request, you can safely ignore this email.\n\nBest regards,\nVehicle System",
                function ($message) use ($targetEmail, $driver) {
                    $message->to($targetEmail, $driver->name ?? 'Driver')
                        ->subject('Password Reset Code - Vehicle System');
                }
            );

            return response()->json([
                'success' => true,
                'message' => 'A verification code has been sent to ' . $targetEmail,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send reset email: ' . $e->getMessage()
            ], 500);
        }
    });

    // Driver reset password - POST /api/mobile/reset-password
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'email' => 'required',
            'code' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $inputEmail = strtolower(trim($request->email));

        try {
            $resetRecord = DB::table('password_resets')
                ->where('email', $inputEmail)
                ->orWhere('email', 'LIKE', '%' . $inputEmail . '%')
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

            // Update driver/user password
            $updated = DB::table('drivers')
                ->where('email', $resetRecord->email)
                ->orWhere('email', 'LIKE', '%' . $inputEmail . '%')
                ->update([
                    'password' => Hash::make($request->password),
                    'updated_at' => now(),
                ]);

            if (!$updated && DB::getSchemaBuilder()->hasTable('users')) {
                DB::table('users')
                    ->where('email', $resetRecord->email)
                    ->orWhere('email', 'LIKE', '%' . $inputEmail . '%')
                    ->update([
                        'password' => Hash::make($request->password),
                        'updated_at' => now(),
                    ]);
            }

            DB::table('password_resets')->where('email', $resetRecord->email)->delete();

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
        try {
            $driver = DB::table('drivers')->where('id', $id)->first();
            
            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 404);
            }

            $vehicles = [];
            
            if (isset($driver->assigned_car_id) && $driver->assigned_car_id) {
                $car = DB::table('cars')->where('id', $driver->assigned_car_id)->first();
                if ($car) {
                    $vehicles[] = [
                        'id' => $car->id,
                        'name' => $car->name ?? ($car->make . ' ' . $car->model),
                        'code' => $car->plate_number ?? $car->code ?? 'CAR-' . $car->id,
                    ];
                }
            }

            if (empty($vehicles)) {
                $allCars = DB::table('cars')->limit(20)->get();
                foreach ($allCars as $car) {
                    $vehicles[] = [
                        'id' => $car->id,
                        'name' => $car->name ?? ($car->make . ' ' . $car->model),
                        'code' => $car->plate_number ?? $car->code ?? 'CAR-' . $car->id,
                    ];
                }
            }

            return response()->json($vehicles);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Submit fuel request
    Route::post('/fuel-requests', function (Request $request) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'car_id' => 'required|integer',
            'car_name' => 'required|string',
            'car_code' => 'required|string',
            'current_fuel_level' => 'required|integer|min:0|max:100',
            'current_mileage' => 'nullable|integer',
            'liters' => 'required|numeric|min:0',
            'price_per_liter' => 'required|numeric|min:0',
            'total_price' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        try {
            // Check if driver and car exist
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            $car = DB::table('cars')->where('id', $validated['car_id'])->first();
            if (!$car) {
                return response()->json([
                    'success' => false,
                    'message' => 'Car not found'
                ], 404);
            }

            if (!DB::getSchemaBuilder()->hasTable('fuel_requests')) {
                return response()->json([
                    'success' => false,
                    'message' => 'fuel_requests table not found. Please run migrations.'
                ], 500);
            }

            $id = DB::table('fuel_requests')->insertGetId([
                'driver_id' => $validated['driver_id'],
                'car_id' => $validated['car_id'],
                'car_name' => $validated['car_name'],
                'car_code' => $validated['car_code'],
                'current_fuel_level' => $validated['current_fuel_level'],
                'current_mileage' => $validated['current_mileage'] ?? 0,
                'liters_requested' => $validated['liters'],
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

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting fuel request: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver fuel requests
    Route::get('/drivers/{id}/fuel-requests', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('fuel_requests')) {
                return response()->json([]);
            }

            $requests = DB::table('fuel_requests')
                ->where('driver_id', $id)
                ->orderBy('requested_at', 'desc')
                ->get();

            return response()->json($requests);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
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
            'trip_id' => 'nullable|integer',
        ]);

        try {
            // Check if driver exists
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            if (!DB::getSchemaBuilder()->hasTable('driver_locations')) {
                return response()->json([
                    'success' => false,
                    'message' => 'driver_locations table not found. Please run migrations.'
                ], 500);
            }

            DB::table('driver_locations')->insert([
                'driver_id' => $validated['driver_id'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'speed' => $validated['speed'] ?? 0,
                'heading' => $validated['heading'] ?? 0,
                'accuracy' => $validated['accuracy'] ?? 0,
                'trip_id' => $validated['trip_id'] ?? null,
                'vehicle_request_id' => null,
                'recorded_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Location saved successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver location history
    Route::get('/drivers/{id}/locations', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('driver_locations')) {
                return response()->json([]);
            }

            $locations = DB::table('driver_locations')
                ->where('driver_id', $id)
                ->orderBy('recorded_at', 'desc')
                ->limit(100)
                ->get();

            return response()->json($locations);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get dashboard statistics
    Route::get('/drivers/{id}/dashboard', function ($id) {
        try {
            $driver = DB::table('drivers')->where('id', $id)->first();
            
            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 404);
            }

            $assignedTrips = 0;
            $activeRoutes = 0;
            $completedTrips = 0;
            
            if (DB::getSchemaBuilder()->hasTable('trips')) {
                $assignedTrips = DB::table('trips')->where('driver_id', $id)->count();
                $activeRoutes = DB::table('trips')->where('driver_id', $id)->where('status', 'active')->count();
                $completedTrips = DB::table('trips')->where('driver_id', $id)->where('status', 'completed')->count();
            }

            $fuelRequestsPending = 0;
            if (DB::getSchemaBuilder()->hasTable('fuel_requests')) {
                $fuelRequestsPending = DB::table('fuel_requests')
                    ->where('driver_id', $id)
                    ->where('status', 'pending')
                    ->count();
            }

            $stats = [
                'assigned_trips' => $assignedTrips,
                'active_routes' => $activeRoutes,
                'completed_trips' => $completedTrips,
                'fuel_requests_pending' => $fuelRequestsPending,
            ];

            return response()->json([
                'driver' => [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                ],
                'stats' => $stats,
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get assigned work/trips for driver
    Route::get('/drivers/{id}/assigned-work', function ($id) {
        try {
            $trips = [];

            // Query employee_requests table - only APPROVED status AND active trip_status
            if (DB::getSchemaBuilder()->hasTable('employee_requests')) {
                $requests = DB::table('employee_requests')
                    ->where('driver_id', $id)
                    ->where('status', 'approved')  // ONLY APPROVED
                    ->where(function($query) {
                        $query->whereIn('trip_status', ['not_started', 'started', 'scheduled', 'pending'])
                              ->orWhereNull('trip_status'); // Include trips without trip_status set
                    })
                    ->orderBy('start_at', 'desc')
                    ->get();
                
                foreach ($requests as $trip) {
                    // Get employee name
                    $employee = DB::table('employees')->where('id', $trip->employee_id)->first();
                    $empName = $employee ? $employee->name : 'N/A';
                    
                    // Get car info
                    $car = DB::table('cars')->where('id', $trip->vehicle_id)->first();
                    $carName = $car ? $car->name : null;
                    $carPlate = $car ? $car->plate_number : null;
                    
                    $trips[] = [
                        'id' => $trip->id,
                        'requester_name' => $empName,
                        'requester_type' => 'Employee',
                        'start_location' => $trip->start_location ?? '',
                        'end_location' => $trip->end_location ?? '',
                        'start_date' => $trip->start_at ? date('M d, Y', strtotime($trip->start_at)) : '',
                        'purpose' => $trip->purpose ?? '',
                        'vehicle_name' => $carName,
                        'vehicle_plate' => $carPlate,
                        'trip_status' => $trip->trip_status ?? 'scheduled',
                        'trip_start_time' => $trip->trip_start_time,
                        'initial_fuel' => $trip->initial_fuel,
                    ];
                }
            }

            return response()->json($trips);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Start trip
    Route::post('/trips/{id}/start', function (Request $request, $id) {
        $validated = $request->validate([
            'initial_fuel' => 'required|numeric',
        ]);

        try {
            if (DB::getSchemaBuilder()->hasTable('employee_requests')) {
                DB::table('employee_requests')
                    ->where('id', $id)
                    ->update([
                        'trip_status' => 'started',
                        'trip_start_time' => now(),
                        'initial_fuel' => $validated['initial_fuel'],
                        'updated_at' => now(),
                    ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Trip started successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // End trip
    Route::post('/trips/{id}/end', function ($id) {
        try {
            if (DB::getSchemaBuilder()->hasTable('employee_requests')) {
                DB::table('employee_requests')
                    ->where('id', $id)
                    ->update([
                        'trip_status' => 'finished',
                        'trip_end_time' => now(),
                        'updated_at' => now(),
                    ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Trip ended successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver trips - full trip history from trip_history table
    Route::get('/drivers/{id}/trip-history', function ($id) {
        try {
            $trips = [];

            // Query trip_history table - actual saved trip data
            if (DB::getSchemaBuilder()->hasTable('trip_history')) {
                $records = DB::table('trip_history')
                    ->where('driver_id', $id)
                    ->orderBy('completed_at', 'desc')
                    ->get();
                
                foreach ($records as $trip) {
                    // Try to get employee name from employee_requests table using trip_id
                    $employeeRequest = DB::table('employee_requests')
                        ->where('id', $trip->trip_id)
                        ->first();
                    
                    $employeeName = 'N/A';
                    $startLocation = 'Unknown';
                    $endLocation = 'Unknown';
                    
                    if ($employeeRequest) {
                        // Get employee name
                        $employee = DB::table('employees')
                            ->where('id', $employeeRequest->employee_id)
                            ->first();
                        $employeeName = $employee->name ?? 'Unknown';
                        
                        // Get locations
                        $startLocation = $employeeRequest->start_location ?? 'Unknown';
                        $endLocation = $employeeRequest->end_location ?? 'Unknown';
                    }
                    
                    $trips[] = [
                        'id' => $trip->id,
                        'trip_id' => $trip->trip_id,
                        'driver_name' => $trip->driver_name,
                        'employee_name' => $employeeName,
                        'start_location' => $startLocation,
                        'end_location' => $endLocation,
                        'total_distance' => $trip->total_distance,
                        'duration' => $trip->duration,
                        'route_points' => $trip->route_points,
                        'average_speed' => $trip->average_speed,
                        'max_speed' => $trip->max_speed,
                        'initial_fuel' => $trip->initial_fuel,
                        'final_fuel' => $trip->final_fuel,
                        'completed_at' => $trip->completed_at ? \Carbon\Carbon::parse($trip->completed_at)->format('M d, Y h:i A') : null,
                        'created_at' => $trip->created_at,
                    ];
                }
            }

            return response()->json($trips);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get driver trips - full trip history
    Route::get('/drivers/{id}/trips', function ($id) {
        try {
            $trips = [];

            // Query employee_requests table for ALL trips
            if (DB::getSchemaBuilder()->hasTable('employee_requests')) {
                $requests = DB::table('employee_requests')
                    ->where('driver_id', $id)
                    ->orderBy('start_at', 'desc')
                    ->get();
                
                foreach ($requests as $trip) {
                    // Get vehicle info
                    $vehicle = DB::table('cars')->where('id', $trip->vehicle_id)->first();
                    
                    // Get employee/requester name
                    $employee = DB::table('employees')->where('id', $trip->employee_id)->first();
                    
                    $trips[] = [
                        'id' => $trip->id,
                        'trip_status' => $trip->trip_status ?? 'pending',
                        'start_location' => $trip->start_location,
                        'end_location' => $trip->end_location,
                        'start_date' => $trip->start_at ? \Carbon\Carbon::parse($trip->start_at)->format('M d, Y') : null,
                        'start_time' => $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->format('h:i A') : null,
                        'end_time' => $trip->trip_end_time ? \Carbon\Carbon::parse($trip->trip_end_time)->format('h:i A') : null,
                        'duration' => $trip->trip_start_time && $trip->trip_end_time ? 
                            \Carbon\Carbon::parse($trip->trip_end_time)->diffInMinutes(\Carbon\Carbon::parse($trip->trip_start_time)) . ' mins' : 
                            'N/A',
                        'vehicle_name' => $vehicle->name ?? 'N/A',
                        'vehicle_plate' => $vehicle->plate_number ?? 'N/A',
                        'purpose' => $trip->purpose,
                        'requester_name' => $employee->name ?? 'N/A',
                    ];
                }
            }

            return response()->json($trips);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | SERVICE REQUEST ROUTES
    |--------------------------------------------------------------------------
    */

    // Submit vehicle service request
    Route::post('/service-requests', function (Request $request) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'driver_name' => 'required|string',
            'vehicle_id' => 'nullable|integer',
            'vehicle_plate_number' => 'required|string',
            'vehicle_model' => 'required|string',
            'service_category' => 'required|string',
            'problem_description' => 'required|string',
            'request_date' => 'required|date',
            'priority' => 'required|string|in:Low,Medium,High,Critical',
            'current_mileage' => 'nullable|integer',
            'additional_comments' => 'nullable|string',
        ]);

        try {
            // Check if driver exists
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            if (!DB::getSchemaBuilder()->hasTable('vehicle_service_requests')) {
                return response()->json([
                    'success' => false,
                    'message' => 'vehicle_service_requests table not found. Please run migrations.'
                ], 500);
            }

            $id = DB::table('vehicle_service_requests')->insertGetId([
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'],
                'vehicle_id' => $validated['vehicle_id'],
                'vehicle_plate_number' => $validated['vehicle_plate_number'],
                'vehicle_model' => $validated['vehicle_model'],
                'service_category' => $validated['service_category'],
                'problem_description' => $validated['problem_description'],
                'request_date' => $validated['request_date'],
                'priority' => $validated['priority'],
                'current_mileage' => $validated['current_mileage'] ?? null,
                'additional_comments' => $validated['additional_comments'] ?? null,
                'status' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service request submitted successfully',
                'data' => ['id' => $id],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting service request: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get service requests by driver
    Route::get('/drivers/{id}/service-requests', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('vehicle_service_requests')) {
                return response()->json([]);
            }

            $requests = DB::table('vehicle_service_requests')
                ->where('driver_id', $id)
                ->orderBy('request_date', 'desc')
                ->get();

            return response()->json($requests);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get maintenance history for driver's vehicles
    Route::get('/drivers/{id}/maintenance-history', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('vehicle_maintenance_records')) {
                return response()->json([]);
            }

            // Get driver's assigned vehicle
            $driver = DB::table('drivers')->where('id', $id)->first();
            
            if (!$driver || !$driver->assigned_car_id) {
                return response()->json([]);
            }

            // Get vehicle info
            $vehicle = DB::table('cars')->where('id', $driver->assigned_car_id)->first();
            
            if (!$vehicle) {
                return response()->json([]);
            }

            $records = DB::table('vehicle_maintenance_records')
                ->where('vehicle_plate_number', $vehicle->plate_number)
                ->orderBy('maintenance_date', 'desc')
                ->get();

            return response()->json($records);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | ACCIDENT REPORT ROUTES
    |--------------------------------------------------------------------------
    */

    // Submit accident report
    Route::post('/accident-reports', function (Request $request) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'driver_name' => 'required|string',
            'vehicle_id' => 'nullable|integer',
            'vehicle_plate_number' => 'required|string',
            'vehicle_model' => 'required|string',
            'trip_reference_number' => 'nullable|string',
            'accident_date' => 'required|date',
            'accident_time' => 'required|string',
            'accident_location' => 'required|string',
            'accident_type' => 'required|string',
            'accident_description' => 'required|string',
            'vehicle_damage_level' => 'required|string',
            'vehicle_safe_to_drive' => 'required|string|in:Yes,No',
            'other_vehicles_involved' => 'required|string|in:Yes,No',
            'other_vehicle_details' => 'nullable|string',
            'injuries_reported' => 'nullable|string|in:Yes,No',
            'injury_details' => 'nullable|string',
            'witnesses' => 'nullable|string|in:Yes,No',
            'witness_details' => 'nullable|string',
            'police_report_filed' => 'nullable|string|in:Yes,No',
            'police_report_number' => 'nullable|string',
            'additional_notes' => 'nullable|string',
        ]);

        try {
            // Check if driver exists
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            if (!DB::getSchemaBuilder()->hasTable('vehicle_accident_reports')) {
                return response()->json([
                    'success' => false,
                    'message' => 'vehicle_accident_reports table not found. Please run migrations.'
                ], 500);
            }

            $id = DB::table('vehicle_accident_reports')->insertGetId([
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'],
                'vehicle_id' => $validated['vehicle_id'],
                'vehicle_plate_number' => $validated['vehicle_plate_number'],
                'vehicle_model' => $validated['vehicle_model'],
                'trip_reference_number' => $validated['trip_reference_number'] ?? null,
                'accident_date' => $validated['accident_date'],
                'accident_time' => $validated['accident_time'],
                'accident_location' => $validated['accident_location'],
                'accident_type' => $validated['accident_type'],
                'accident_description' => $validated['accident_description'],
                'vehicle_damage_level' => $validated['vehicle_damage_level'],
                'vehicle_safe_to_drive' => $validated['vehicle_safe_to_drive'],
                'other_vehicles_involved' => $validated['other_vehicles_involved'],
                'other_vehicle_details' => $validated['other_vehicle_details'] ?? null,
                'injuries_reported' => $validated['injuries_reported'] ?? 'No',
                'injury_details' => $validated['injury_details'] ?? null,
                'witnesses' => $validated['witnesses'] ?? 'No',
                'witness_details' => $validated['witness_details'] ?? null,
                'police_report_filed' => $validated['police_report_filed'] ?? 'No',
                'police_report_number' => $validated['police_report_number'] ?? null,
                'additional_notes' => $validated['additional_notes'] ?? null,
                'investigation_status' => 'Reported',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Accident report submitted successfully',
                'data' => ['id' => $id],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error submitting accident report: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get accident reports by driver
    Route::get('/drivers/{id}/accident-reports', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('vehicle_accident_reports')) {
                return response()->json([]);
            }

            $reports = DB::table('vehicle_accident_reports')
                ->where('driver_id', $id)
                ->orderBy('accident_date', 'desc')
                ->get();

            return response()->json($reports);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Upload photo/document for service request or accident report
    Route::post('/upload-photo', function (Request $request) {
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB max
            'type' => 'required|string|in:service_request,accident_report',
            'record_id' => 'nullable|integer',
        ]);

        try {
            if (!$request->hasFile('photo')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No photo file provided'
                ], 400);
            }

            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/uploads/' . $validated['type'], $filename);
            
            $url = asset('storage/uploads/' . $validated['type'] . '/' . $filename);

            return response()->json([
                'success' => true,
                'message' => 'Photo uploaded successfully',
                'data' => [
                    'path' => $path,
                    'url' => $url,
                    'filename' => $filename,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading photo: ' . $e->getMessage()
            ], 500);
        }
    });

    // Save trip history with complete information
    Route::post('/trip-history', function (Request $request) {
        $validated = $request->validate([
            'trip_id' => 'required|integer',
            'driver_id' => 'required|integer',
            'driver_name' => 'required|string',
            'total_distance' => 'required|numeric',
            'duration' => 'required|string',
            'route_points' => 'required|string',
            'average_speed' => 'nullable|numeric',
            'max_speed' => 'nullable|numeric',
            'initial_fuel' => 'nullable|numeric',
            'final_fuel' => 'nullable|numeric',
        ]);

        try {
            if (!DB::getSchemaBuilder()->hasTable('trip_history')) {
                return response()->json([
                    'success' => false,
                    'message' => 'trip_history table not found'
                ], 500);
            }

            DB::table('trip_history')->insert([
                'trip_id' => $validated['trip_id'],
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'],
                'total_distance' => $validated['total_distance'],
                'duration' => $validated['duration'],
                'route_points' => $validated['route_points'],
                'average_speed' => $validated['average_speed'] ?? 0,
                'max_speed' => $validated['max_speed'] ?? 0,
                'initial_fuel' => $validated['initial_fuel'] ?? 0,
                'final_fuel' => $validated['final_fuel'] ?? 0,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trip history saved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Update driver profile
    Route::post('/drivers/{id}/update-profile', function (Request $request, $id) {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'phone' => 'nullable|string',
            'license_number' => 'nullable|string',
            'gender' => 'nullable|string',
        ]);

        try {
            DB::table('drivers')
                ->where('id', $id)
                ->update(array_merge($validated, ['updated_at' => now()]));

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Upload profile photo
    Route::post('/drivers/{id}/upload-photo', function (Request $request, $id) {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            if (!$request->hasFile('photo')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No photo provided'
                ], 400);
            }

            $file = $request->file('photo');
            $filename = 'driver_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/drivers', $filename);

            DB::table('drivers')
                ->where('id', $id)
                ->update([
                    'profile_photo' => 'drivers/' . $filename,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Photo uploaded successfully',
                'url' => asset('storage/drivers/' . $filename)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Save trip history with complete information
    Route::post('/trip-history', function (Request $request) {
        $validated = $request->validate([
            'trip_id' => 'required|integer',
            'driver_id' => 'required|integer',
            'driver_name' => 'required|string',
            'total_distance' => 'required|numeric',
            'duration' => 'required|string',
            'route_points' => 'required|array',
            'average_speed' => 'nullable|numeric',
            'max_speed' => 'nullable|numeric',
            'initial_fuel' => 'nullable|numeric',
            'final_fuel' => 'nullable|numeric',
        ]);

        try {
            // Create trip_history table if not exists
            if (!DB::getSchemaBuilder()->hasTable('trip_history')) {
                DB::statement("
                    CREATE TABLE trip_history (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        trip_id INT NOT NULL,
                        driver_id INT NOT NULL,
                        driver_name VARCHAR(255),
                        total_distance DECIMAL(10,2),
                        duration VARCHAR(50),
                        route_points JSON,
                        average_speed DECIMAL(10,2),
                        max_speed DECIMAL(10,2),
                        initial_fuel DECIMAL(10,2),
                        final_fuel DECIMAL(10,2),
                        completed_at TIMESTAMP,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        INDEX idx_trip (trip_id),
                        INDEX idx_driver (driver_id),
                        INDEX idx_completed (completed_at)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
            }

            $id = DB::table('trip_history')->insertGetId([
                'trip_id' => $validated['trip_id'],
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'],
                'total_distance' => $validated['total_distance'],
                'duration' => $validated['duration'],
                'route_points' => json_encode($validated['route_points']),
                'average_speed' => $validated['average_speed'] ?? 0,
                'max_speed' => $validated['max_speed'] ?? 0,
                'initial_fuel' => $validated['initial_fuel'] ?? 0,
                'final_fuel' => $validated['final_fuel'] ?? 0,
                'completed_at' => $validated['completed_at'] ?? now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trip history saved successfully',
                'data' => ['id' => $id],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving trip history: ' . $e->getMessage()
            ], 500);
        }
    });

    // Delete trip history
    Route::delete('/trip-history/{id}', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('trip_history')) {
                return response()->json(['message' => 'Trip history table not found'], 404);
            }

            $deleted = DB::table('trip_history')->where('id', $id)->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Trip deleted successfully'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Trip not found'
                ], 404);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting trip: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get live tracking - all active drivers or by driver name
    Route::get('/driver-locations', function (Request $request) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('driver_locations')) {
                return response()->json([]);
            }

            $query = DB::table('driver_locations')
                ->join('drivers', 'driver_locations.driver_id', '=', 'drivers.id')
                ->select(
                    'driver_locations.*',
                    'drivers.name as driver_name',
                    'drivers.phone as driver_phone',
                    'drivers.assigned_car_id'
                );

            // Filter by driver name if provided
            if ($request->has('driver_name')) {
                $query->where('drivers.name', 'LIKE', '%' . $request->driver_name . '%');
            }

            // Filter by driver ID if provided
            if ($request->has('driver_id')) {
                $query->where('driver_locations.driver_id', $request->driver_id);
            }

            // Get only recent locations (last 10 minutes for TRUE LIVE tracking)
            $locations = $query->where('driver_locations.recorded_at', '>=', now()->subMinutes(10))
                ->orderBy('driver_locations.recorded_at', 'desc')
                ->limit(100)
                ->get();

            // Get vehicle info for each location
            foreach ($locations as $location) {
                if ($location->assigned_car_id) {
                    $car = DB::table('cars')->where('id', $location->assigned_car_id)->first();
                    if ($car) {
                        $location->vehicle_name = $car->name ?? ($car->make . ' ' . $car->model);
                        $location->vehicle_plate = $car->plate_number;
                    }
                }
            }

            return response()->json($locations);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get current active drivers (drivers who sent location in last 2 minutes)
    Route::get('/active-drivers', function () {
        try {
            if (!DB::getSchemaBuilder()->hasTable('driver_locations')) {
                return response()->json([]);
            }

            // Get latest location for each driver in last 2 minutes
            $activeDrivers = DB::table('driver_locations')
                ->join('drivers', 'driver_locations.driver_id', '=', 'drivers.id')
                ->select(
                    'drivers.id',
                    'drivers.name',
                    'drivers.phone',
                    'drivers.assigned_car_id',
                    DB::raw('MAX(driver_locations.recorded_at) as last_seen'),
                    DB::raw('COUNT(*) as location_count')
                )
                ->where('driver_locations.recorded_at', '>=', now()->subMinutes(2))
                ->groupBy('drivers.id', 'drivers.name', 'drivers.phone', 'drivers.assigned_car_id')
                ->get();

            // Add vehicle info
            foreach ($activeDrivers as $driver) {
                if ($driver->assigned_car_id) {
                    $car = DB::table('cars')->where('id', $driver->assigned_car_id)->first();
                    if ($car) {
                        $driver->vehicle_name = $car->name ?? ($car->make . ' ' . $car->model);
                        $driver->vehicle_plate = $car->plate_number;
                    }
                }
            }

            return response()->json($activeDrivers);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get all trip history
    Route::get('/trip-history', function () {
        try {
            if (!DB::getSchemaBuilder()->hasTable('trip_history')) {
                return response()->json([]);
            }

            $trips = DB::table('trip_history')
                ->orderBy('completed_at', 'desc')
                ->limit(50)
                ->get();

            // Parse route_points JSON for each trip
            foreach ($trips as $trip) {
                $trip->route_points = json_decode($trip->route_points);
            }

            return response()->json($trips);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Get specific trip history details
    Route::get('/trip-history/{id}', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('trip_history')) {
                return response()->json(['message' => 'Trip history not found'], 404);
            }

            $trip = DB::table('trip_history')->where('id', $id)->first();

            if (!$trip) {
                return response()->json(['message' => 'Trip not found'], 404);
            }

            // Parse route_points JSON
            $trip->route_points = json_decode($trip->route_points);

            return response()->json($trip);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

});

// Debug routes (outside mobile prefix)
Route::get('/debug/drivers', function () {
    try {
        $drivers = DB::table('drivers')->select('id', 'name', 'email')->get();
        return response()->json($drivers);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// DEBUG: Get employee requests with driver_id values
Route::get('/debug/employee-requests', function () {
    try {
        $requests = DB::table('employee_requests')
            ->leftJoin('employees', 'employee_requests.employee_id', '=', 'employees.id')
            ->select(
                'employee_requests.id',
                'employee_requests.driver_id',
                'employees.name as employee_name',
                'employee_requests.start_location',
                'employee_requests.end_location',
                'employee_requests.trip_status'
            )
            ->limit(20)
            ->get();
        return response()->json($requests);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

