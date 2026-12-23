<?php

/*
|--------------------------------------------------------------------------
| MOBILE APP API ROUTES - Separate from Website
|--------------------------------------------------------------------------
| 
| These routes are loaded automatically and use prefix /api/mobile/
| to avoid conflicts with existing website API routes.
|
| This file contains all mobile app specific endpoints including:
| - Authentication (login, forgot password, reset password)
| - Driver data (vehicles, locations, fuel requests)
*/

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

// All mobile app routes use /mobile prefix to avoid conflicts
Route::prefix('mobile')->group(function () {

    // Health check - Test: GET /api/mobile/health
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'VMS Mobile API is running',
            'timestamp' => now(),
            'database' => config('database.connections.mysql.database')
        ]);
    });

    // Driver login for mobile app - POST /api/mobile/login
    Route::post('/login', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            // Find driver in database
            $driver = DB::table('drivers')->where('email', $request->email)->first();

            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 401);
            }

            // Verify password
            if (!Hash::check($request->password, $driver->password)) {
                return response()->json(['message' => 'Invalid password'], 401);
            }

            // Generate token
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

            // Return driver data (matching Flutter app UserModel)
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
            return response()->json([
                'message' => 'Login error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Driver forgot password - POST /api/mobile/forgot-password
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

            // Save reset code (hashed for security)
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

    // Driver reset password - POST /api/mobile/reset-password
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

            // Expire after 60 minutes
            if (\Carbon\Carbon::parse($resetRecord->created_at)->addMinutes(60)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Verification code has expired. Please request a new one.'
                ], 422);
            }

            // Update driver password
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

    // Get driver's assigned vehicles - GET /api/mobile/drivers/{id}/vehicles
    Route::get('/drivers/{id}/vehicles', function ($id) {
        try {
            $driver = DB::table('drivers')->where('id', $id)->first();
            
            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 404);
            }

            $vehicles = [];
            
            // Try to get assigned vehicle
            if (isset($driver->assigned_car_id) && $driver->assigned_car_id) {
                $car = DB::table('cars')->where('id', $driver->assigned_car_id)->first();
                if ($car) {
                    $vehicles[] = [
                        'id' => $car->id,
                        'name' => $car->name ?? ($car->make . ' ' . $car->model),
                        'code' => $car->code ?? 'CAR-' . $car->id,
                        'plate_number' => $car->plate_number ?? '',
                        'mileage' => $car->mileage ?? 0,
                    ];
                }
            }

            // If no assigned vehicle, get all available cars
            if (empty($vehicles)) {
                $allCars = DB::table('cars')->limit(20)->get();
                foreach ($allCars as $car) {
                    $vehicles[] = [
                        'id' => $car->id,
                        'name' => $car->name ?? ($car->make . ' ' . $car->model),
                        'code' => $car->code ?? 'CAR-' . $car->id,
                        'plate_number' => $car->plate_number ?? '',
                        'mileage' => $car->mileage ?? 0,
                    ];
                }
            }

            return response()->json($vehicles);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Submit complaint - POST /api/mobile/complaints
    Route::post('/complaints', function (Request $request) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'driver_name' => 'required|string',
            'category' => 'required|string',
            'subject' => 'required|string',
            'description' => 'required|string',
            'priority' => 'nullable|string|in:low,medium,high',
        ]);

        try {
            // Get driver's company_name
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            
            $id = DB::table('complaints')->insertGetId([
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'],
                'complainer_type' => 'App\Models\Driver', // Must match web interface format
                'complainer_id' => $validated['driver_id'],
                'department_id' => null,
                'subject' => $validated['subject'],
                'message' => $validated['description'], // Table uses 'message' not 'description'
                'category' => $validated['category'],
                'description' => $validated['description'], // Also save to description field
                'status' => 'pending',
                'priority' => $validated['priority'] ?? 'medium',
                'ai_triaged' => 0,
                'company_name' => $driver ? $driver->company_name : null, // Add company_name
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Complaint submitted successfully',
                'data' => ['id' => $id],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver complaints - GET /api/mobile/drivers/{id}/complaints
    Route::get('/drivers/{id}/complaints', function ($id) {
        try {
            if (!DB::getSchemaBuilder()->hasTable('complaints')) {
                return response()->json([]);
            }

            $complaints = DB::table('complaints')
                ->where('driver_id', $id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($complaint) {
                    // Count replies
                    $replyCount = DB::table('complaint_replies')
                        ->where('complaint_id', $complaint->id)
                        ->count();
                    
                    return [
                        'id' => $complaint->id,
                        'category' => $complaint->category ?? 'General',
                        'subject' => $complaint->subject,
                        'description' => $complaint->description ?? $complaint->message ?? '',
                        'status' => $complaint->status,
                        'priority' => $complaint->priority ?? 'medium',
                        'created_at' => $complaint->created_at,
                        'reply_count' => $replyCount,
                        'has_replies' => $replyCount > 0,
                    ];
                });

            return response()->json($complaints);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get complaint details with replies - GET /api/mobile/complaints/{id}
    Route::get('/complaints/{id}', function ($id) {
        try {
            $complaint = DB::table('complaints')->where('id', $id)->first();
            
            if (!$complaint) {
                return response()->json(['message' => 'Complaint not found'], 404);
            }

            // Get replies
            $replies = DB::table('complaint_replies')
                ->where('complaint_id', $id)
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($reply) {
                    // Determine replier name
                    $replierName = 'System';
                    $isManager = false;
                    
                    if (strpos($reply->replier_type, 'VehicleManager') !== false) {
                        $replierName = 'Vehicle Manager';
                        $isManager = true;
                    } elseif (strpos($reply->replier_type, 'Admin') !== false) {
                        $replierName = 'Admin';
                        $isManager = true;
                    } elseif (strpos($reply->replier_type, 'Driver') !== false) {
                        $driver = DB::table('drivers')->where('id', $reply->replier_id)->first();
                        $replierName = $driver ? $driver->name : 'Driver';
                    }
                    
                    return [
                        'id' => $reply->id,
                        'message' => $reply->message,
                        'replier_name' => $replierName,
                        'replier_type' => $reply->replier_type,
                        'is_manager' => $isManager,
                        'created_at' => $reply->created_at,
                    ];
                });

            return response()->json([
                'id' => $complaint->id,
                'category' => $complaint->category ?? 'General',
                'subject' => $complaint->subject,
                'description' => $complaint->description ?? $complaint->message ?? '',
                'status' => $complaint->status,
                'priority' => $complaint->priority ?? 'medium',
                'created_at' => $complaint->created_at,
                'replies' => $replies,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    });

    // Send reply to complaint - POST /api/mobile/complaints/{id}/reply
    Route::post('/complaints/{id}/reply', function (Request $request, $id) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'message' => 'required|string',
        ]);

        try {
            $complaint = DB::table('complaints')->where('id', $id)->first();
            
            if (!$complaint) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complaint not found'
                ], 404);
            }

            // Insert reply
            $replyId = DB::table('complaint_replies')->insertGetId([
                'complaint_id' => $id,
                'replier_type' => 'App\Models\Driver',
                'replier_id' => $validated['driver_id'],
                'message' => $validated['message'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Reply sent successfully',
                'data' => ['id' => $replyId],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Check for new replies notification - GET /api/mobile/drivers/{id}/complaint-notifications
    Route::get('/drivers/{id}/complaint-notifications', function ($id) {
        try {
            // Get driver's complaints
            $complaintIds = DB::table('complaints')
                ->where('driver_id', $id)
                ->pluck('id');

            if ($complaintIds->isEmpty()) {
                return response()->json([
                    'has_new_replies' => false,
                    'count' => 0,
                    'complaints' => [],
                ]);
            }

            // Find replies from management (not from this driver)
            $newReplies = DB::table('complaint_replies')
                ->whereIn('complaint_id', $complaintIds)
                ->where('replier_type', '!=', 'App\Models\Driver')
                ->orWhere(function($query) use ($id) {
                    $query->where('replier_type', 'App\Models\Driver')
                          ->where('replier_id', '!=', $id);
                })
                ->where('created_at', '>', now()->subDays(7)) // Last 7 days
                ->orderBy('created_at', 'desc')
                ->get();

            $complaintsWithReplies = [];
            foreach ($newReplies as $reply) {
                $complaint = DB::table('complaints')->where('id', $reply->complaint_id)->first();
                if ($complaint) {
                    $complaintsWithReplies[] = [
                        'complaint_id' => $complaint->id,
                        'subject' => $complaint->subject,
                        'reply_message' => $reply->message,
                        'replied_at' => $reply->created_at,
                    ];
                }
            }

            return response()->json([
                'has_new_replies' => count($complaintsWithReplies) > 0,
                'count' => count($complaintsWithReplies),
                'complaints' => array_slice($complaintsWithReplies, 0, 5), // Last 5
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'has_new_replies' => false,
                'count' => 0,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    });

    // Submit fuel request - POST /api/mobile/fuel-requests
    Route::post('/fuel-requests', function (Request $request) {
        $validated = $request->validate([
            'driver_id' => 'required|integer',
            'driver_name' => 'nullable|string',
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
            // Get driver info to get company_name
            $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            // Log incoming data
            \Log::info('Fuel Request Submission', [
                'driver_id' => $validated['driver_id'],
                'driver_name' => $validated['driver_name'] ?? $driver->name,
                'car_id' => $validated['car_id'],
                'liters' => $validated['liters'],
                'reason' => $validated['reason'],
                'company_name' => $driver->company_name,
            ]);

            // Insert fuel request - using liters_requested to match the table schema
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
                'company_name' => $driver->company_name,
                'employee_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            \Log::info('Fuel Request Inserted', ['id' => $id]);

            // Notify all admins about new fuel request
            try {
                $admins = DB::table('admins')->get();
                $driver = DB::table('drivers')->where('id', $validated['driver_id'])->first();
                
                \Log::info('Found admins for notification', ['count' => $admins->count()]);
                
                foreach($admins as $admin) {
                    DB::table('notifications')->insert([
                        'user_id' => $admin->id,
                        'user_type' => 'App\Models\Admin',
                        'type' => 'fuel_request',
                        'title' => 'New Fuel Request',
                        'message' => "New Fuel Request: " . ($driver->name ?? 'Driver') . " requested " . $validated['liters'] . "L.",
                        'route' => '/admin/fuel-requests',
                        'is_read' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                \Log::info('Notifications sent to admins');
            } catch (\Exception $notifyErr) {
                \Log::warning('Failed to notify admins about fuel request: ' . $notifyErr->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Fuel request submitted successfully',
                'data' => ['id' => $id],
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Fuel Request Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting fuel request: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver's fuel requests - GET /api/mobile/drivers/{id}/fuel-requests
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

    // Update GPS location - POST /api/mobile/driver-locations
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
            // Check if table exists
            if (DB::getSchemaBuilder()->hasTable('driver_locations')) {
                DB::table('driver_locations')->insert([
                    'driver_id' => $validated['driver_id'],
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'speed' => $validated['speed'] ?? 0,
                    'heading' => $validated['heading'] ?? 0,
                    'accuracy' => $validated['accuracy'] ?? 0,
                    'trip_id' => $validated['trip_id'] ?? null,
                    'recorded_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Location saved successfully'
                ], 201);
            }

            return response()->json([
                'success' => false,
                'message' => 'driver_locations table not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });

    // Get driver location history - GET /api/mobile/drivers/{id}/locations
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

    // TEST endpoint to manually update status - GET /api/mobile/fuel-requests/{id}/test-complete
    Route::get('/fuel-requests/{id}/test-complete', function ($id) {
        try {
            $fuelRequest = DB::table('fuel_requests')->where('id', $id)->first();
            
            if (!$fuelRequest) {
                return response()->json(['error' => 'Not found'], 404);
            }
            
            $updated = DB::table('fuel_requests')
                ->where('id', $id)
                ->update([
                    'status' => 'completed',
                    'fuel_given_date' => now(),
                    'updated_at' => now(),
                ]);
            
            $after = DB::table('fuel_requests')->where('id', $id)->first();
            
            return response()->json([
                'before_status' => $fuelRequest->status,
                'after_status' => $after->status,
                'rows_updated' => $updated,
                'fuel_given_date' => $after->fuel_given_date,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });

    // Upload receipt for fuel request - POST /api/mobile/fuel-requests/{id}/upload-receipt
    Route::post('/fuel-requests/{id}/upload-receipt', function (Request $request, $id) {
        try {
            // Validate fuel request exists
            if (!DB::getSchemaBuilder()->hasTable('fuel_requests')) {
                return response()->json([
                    'success' => false,
                    'message' => 'fuel_requests table not found'
                ], 404);
            }

            $fuelRequest = DB::table('fuel_requests')->where('id', $id)->first();
            
            if (!$fuelRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fuel request not found'
                ], 404);
            }

            // Log the current state
            \Log::info('Mobile Upload - Request Details', [
                'id' => $id,
                'current_status' => $fuelRequest->status,
                'has_receipt' => !empty($fuelRequest->receipt_path),
                'receipt_path' => $fuelRequest->receipt_path,
            ]);

            // Only allow upload for approved or accepted requests (matching website logic)
            if (!in_array($fuelRequest->status, ['approved', 'accepted'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Receipt can only be uploaded for approved or accepted fuel requests. Current status: ' . $fuelRequest->status
                ], 400);
            }

            // Validate receipt file
            $request->validate([
                'receipt' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
            ]);

            // Store the receipt image
            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $path = $file->store('fuel_receipts', 'public');
                
                // Log before update
                \Log::info('Mobile Receipt Upload - Before Update', [
                    'fuel_request_id' => $id,
                    'old_status' => $fuelRequest->status,
                    'new_path' => $path,
                ]);
                
                // Update fuel request with receipt path, status, and date
                $updated = DB::table('fuel_requests')
                    ->where('id', $id)
                    ->update([
                        'receipt_path' => $path,
                        'status' => 'completed',  // ✅ Change status to completed
                        'fuel_given_date' => now(),  // ✅ Set fuel given date
                        'updated_at' => now(),
                    ]);

                // Log after update
                \Log::info('Mobile Receipt Upload - After Update', [
                    'fuel_request_id' => $id,
                    'rows_updated' => $updated,
                    'new_status' => 'completed',
                ]);

                // Build full URL for the uploaded receipt
                $receiptUrl = asset('storage/' . $path);

                return response()->json([
                    'success' => true,
                    'message' => 'Receipt uploaded successfully! Status changed to completed.',
                    'data' => [
                        'receipt_path' => $path,
                        'receipt_url' => $receiptUrl,
                        'status' => 'completed',
                        'fuel_given_date' => now()->toDateTimeString(),
                    ],
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'No receipt file provided'
            ], 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading receipt: ' . $e->getMessage()
            ], 500);
        }
    });

    // Change password - POST /api/mobile/drivers/{id}/change-password
    Route::post('/drivers/{id}/change-password', function (Request $request, $id) {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        try {
            $driver = DB::table('drivers')->where('id', $id)->first();

            if (!$driver) {
                return response()->json(['message' => 'Driver not found'], 404);
            }

            // Verify current password
            if (!Hash::check($request->current_password, $driver->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 401);
            }

            // Update password
            DB::table('drivers')
                ->where('id', $id)
                ->update([
                    'password' => Hash::make($request->new_password),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing password: ' . $e->getMessage()
            ], 500);
        }
    });

    // Reset password with verification code - POST /api/mobile/reset-password
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|string|min:6',
        ]);

        try {
            // Check if verification code exists and is valid
            $reset = DB::table('password_resets')
                ->where('email', $request->email)
                ->first();

            if (!$reset) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired verification code'
                ], 401);
            }

            // Verify the token
            if (!Hash::check($request->token, $reset->token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Verification code is incorrect'
                ], 401);
            }

            // Check if code is expired (older than 60 minutes)
            $createdAt = \Carbon\Carbon::parse($reset->created_at);
            if ($createdAt->addMinutes(60)->isPast()) {
                DB::table('password_resets')->where('email', $request->email)->delete();
                return response()->json([
                    'success' => false,
                    'message' => 'Verification code has expired. Please request a new one.'
                ], 401);
            }

            // Find driver
            $driver = DB::table('drivers')->where('email', $request->email)->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver account not found'
                ], 404);
            }

            // Update password
            DB::table('drivers')
                ->where('id', $driver->id)
                ->update([
                    'password' => Hash::make($request->password),
                    'updated_at' => now(),
                ]);

            // Delete used reset token
            DB::table('password_resets')->where('email', $request->email)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully. You can now login with your new password.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error resetting password: ' . $e->getMessage()
            ], 500);
        }
    });

});
