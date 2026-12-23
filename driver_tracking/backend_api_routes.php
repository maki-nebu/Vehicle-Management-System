<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\FuelRequestController;
use App\Http\Controllers\Api\TripController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ComplainController;
use App\Http\Controllers\Api\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes for VMS Driver Mobile App
|--------------------------------------------------------------------------
|
| Copy this content to: routes/api.php in your Laravel project
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now(),
        'message' => 'VMS API is running'
    ]);
});

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Driver Dashboard & Profile
    Route::get('/drivers/{id}/dashboard', [DriverController::class, 'dashboard']);
    Route::get('/drivers/{id}', [DriverController::class, 'show']);
    Route::put('/drivers/{id}', [DriverController::class, 'update']);
    Route::post('/drivers/{id}/avatar', [DriverController::class, 'uploadAvatar']);
    
    // Vehicles
    Route::get('/drivers/{id}/vehicles', [VehicleController::class, 'driverVehicles']);
    Route::get('/cars', [VehicleController::class, 'index']);
    Route::get('/cars/{id}', [VehicleController::class, 'show']);
    
    // Fuel Requests
    Route::post('/fuel-requests', [FuelRequestController::class, 'store']);
    Route::get('/drivers/{id}/fuel-requests', [FuelRequestController::class, 'driverRequests']);
    Route::get('/fuel-requests/{id}', [FuelRequestController::class, 'show']);
    Route::put('/fuel-requests/{id}', [FuelRequestController::class, 'update']);
    Route::delete('/fuel-requests/{id}', [FuelRequestController::class, 'destroy']);
    
    // Trips & Assigned Work
    Route::get('/drivers/{id}/assigned-work', [TripController::class, 'assignedWork']);
    Route::get('/drivers/{id}/trips', [TripController::class, 'driverTrips']);
    Route::get('/trips/{id}', [TripController::class, 'show']);
    Route::post('/trips', [TripController::class, 'store']);
    Route::post('/trips/{id}/start', [TripController::class, 'start']);
    Route::post('/trips/{id}/complete', [TripController::class, 'complete']);
    Route::put('/trips/{id}', [TripController::class, 'update']);
    
    // GPS Locations
    Route::post('/driver-locations', [LocationController::class, 'store']);
    Route::get('/drivers/{id}/locations', [LocationController::class, 'driverLocations']);
    Route::get('/drivers/{id}/current-location', [LocationController::class, 'currentLocation']);
    
    // Complains
    Route::post('/complains', [ComplainController::class, 'store']);
    Route::get('/drivers/{id}/complains', [ComplainController::class, 'driverComplains']);
    Route::get('/complains/{id}', [ComplainController::class, 'show']);
    Route::put('/complains/{id}', [ComplainController::class, 'update']);
    
    // Reports
    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/drivers/{id}/reports', [ReportController::class, 'driverReports']);
    Route::get('/reports/{id}', [ReportController::class, 'show']);
});
