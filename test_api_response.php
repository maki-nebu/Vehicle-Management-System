<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== SIMULATING API RESPONSE ===" . PHP_EOL . PHP_EOL;

// Active vehicle trips
$activeVTrips = \App\Models\VehicleRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();
    
// Active employee trips
$activeETrips = \App\Models\EmployeeRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();

$allActive = $activeVTrips->concat($activeETrips);
$response = collect();

foreach ($allActive as $trip) {
    // Skip if no vehicle or driver
    if (!$trip->vehicle || !$trip->driver) {
        continue;
    }
    
    // Try to get location with trip ID first (preferred)
    $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                ->where('vehicle_request_id', $trip->id)
                ->orderBy('created_at', 'desc')
                ->first();
    
    // If no location found with trip ID, get the driver's latest location (fallback)
    if (!$loc) {
        $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                    ->orderBy('created_at', 'desc')
                    ->first();
    }
    
    // Include location if found
    if ($loc) {
        $isVehicle = $trip instanceof \App\Models\VehicleRequest;
        $jobId = ($isVehicle ? 'v_' : 'e_') . $trip->id;

        $response->push([
            'id' => $loc->id,
            'vehicle_request_id' => $jobId,
            'latitude' => $loc->latitude,
            'longitude' => $loc->longitude,
            'plate_number' => $trip->vehicle->plate_number ?? 'N/A',
            'vehicle_type' => $trip->vehicle->type ?? 'Vehicle',
            'driver_name' => $trip->driver->name ?? 'N/A',
            'health_score' => $trip->vehicle->health_score ?? 100,
            'ai_status' => $trip->vehicle->ai_status ?? 'optimal',
            'last_update' => $loc->created_at->diffForHumans()
        ]);
    }
}

echo "Total locations: " . $response->count() . PHP_EOL . PHP_EOL;
echo json_encode($response->values(), JSON_PRETTY_PRINT) . PHP_EOL;
