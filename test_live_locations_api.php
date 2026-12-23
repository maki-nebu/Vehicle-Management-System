<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING LIVE LOCATIONS API ===" . PHP_EOL . PHP_EOL;

// Simulate the controller logic
$activeVTrips = \App\Models\VehicleRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();
    
$activeETrips = \App\Models\EmployeeRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();

$allActive = $activeVTrips->concat($activeETrips);
$response = collect();

foreach ($allActive as $trip) {
    echo "Processing Trip ID: " . $trip->id . PHP_EOL;
    
    // Skip if no vehicle or driver
    if (!$trip->vehicle || !$trip->driver) {
        echo "  ❌ Skipped: Missing vehicle or driver" . PHP_EOL;
        continue;
    }
    
    echo "  Driver: " . $trip->driver->name . " (ID: " . $trip->driver_id . ")" . PHP_EOL;
    echo "  Vehicle: " . $trip->vehicle->plate_number . PHP_EOL;
    
    // Try to get location with trip ID first (preferred)
    $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                ->where('vehicle_request_id', $trip->id)
                ->orderBy('created_at', 'desc')
                ->first();
    
    if ($loc) {
        echo "  ✅ Found GPS with trip_id: " . $loc->latitude . "/" . $loc->longitude . " at " . $loc->created_at . PHP_EOL;
    } else {
        echo "  ⚠️  No GPS with trip_id, trying fallback..." . PHP_EOL;
        // If no location found with trip ID, get the driver's latest location (fallback)
        $loc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
                    ->orderBy('created_at', 'desc')
                    ->first();
        if ($loc) {
            echo "  ✅ Found GPS (fallback): " . $loc->latitude . "/" . $loc->longitude . " at " . $loc->created_at . PHP_EOL;
        } else {
            echo "  ❌ No GPS found at all" . PHP_EOL;
        }
    }
    
    if ($loc) {
        $minutesAgo = $loc->created_at->diffInMinutes(now());
        $isRecent = $minutesAgo <= 10;
        echo "  ⏰ Location age: " . $minutesAgo . " minutes ago (" . ($isRecent ? "RECENT" : "OLD") . ")" . PHP_EOL;
        
        if ($isRecent) {
            $isVehicle = $trip instanceof \App\Models\VehicleRequest;
            $jobId = ($isVehicle ? 'v_' : 'e_') . $trip->id;
            
            $data = [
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
            ];
            
            $response->push($data);
            echo "  ✅ ADDED TO RESPONSE" . PHP_EOL;
        } else {
            echo "  ⏰ Skipped: Location too old" . PHP_EOL;
        }
    }
    
    echo PHP_EOL;
}

echo "=== FINAL RESPONSE ===" . PHP_EOL;
echo "Total locations to show on map: " . $response->count() . PHP_EOL . PHP_EOL;

if ($response->count() > 0) {
    echo json_encode($response->values(), JSON_PRETTY_PRINT) . PHP_EOL;
} else {
    echo "No locations to display on map." . PHP_EOL;
}
