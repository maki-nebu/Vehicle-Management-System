<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/driver/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $driver = \App\Models\Driver::where('email', $request->email)->first();

    if (! $driver || ! \Illuminate\Support\Facades\Hash::check($request->password, $driver->password)) {
        return response()->json([
            'message' => 'Invalid login credentials'
        ], 401);
    }

    $token = $driver->createToken('driver_mobile_app')->plainTextToken;

    return response()->json([
        'token' => $token,
        'driver' => $driver,
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/driver/dashboard', [\App\Http\Controllers\Api\DriverAppController::class, 'dashboard']);
    Route::post('/driver/jobs/{id}/start', [\App\Http\Controllers\Api\DriverAppController::class, 'startJob']);
    Route::post('/driver/jobs/{id}/stop', [\App\Http\Controllers\Api\DriverAppController::class, 'stopJob']);
    Route::post('/driver/location', [\App\Http\Controllers\Api\DriverAppController::class, 'updateLocation']);
});
