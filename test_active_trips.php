<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ACTIVE TRIPS WITH GPS ===" . PHP_EOL . PHP_EOL;

// Get active EmployeeRequest trips
$activeETrips = \App\Models\EmployeeRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();

echo "Found " . $activeETrips->count() . " active EmployeeRequest trips:" . PHP_EOL . PHP_EOL;

foreach($activeETrips as $trip) {
    echo "Trip ID: " . $trip->id . PHP_EOL;
    echo "  Driver: " . ($trip->driver->name ?? 'N/A') . " (ID: " . $trip->driver_id . ")" . PHP_EOL;
    echo "  Vehicle: " . ($trip->vehicle->plate_number ?? 'N/A') . PHP_EOL;
    echo "  Status: " . $trip->status . ", Trip Status: " . $trip->trip_status . PHP_EOL;
    
    // Check GPS for this specific trip
    $gpsWithTrip = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
        ->where('vehicle_request_id', $trip->id)
        ->orderBy('created_at', 'desc')
        ->first();
    
    // Check GPS for this driver (any trip)
    $gpsAny = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
        ->orderBy('created_at', 'desc')
        ->first();
    
    if($gpsWithTrip) {
        echo "  ✅ GPS with trip_id: Lat=" . $gpsWithTrip->latitude . ", Lng=" . $gpsWithTrip->longitude . ", Time=" . $gpsWithTrip->created_at . PHP_EOL;
    } else {
        echo "  ❌ No GPS found with vehicle_request_id=" . $trip->id . PHP_EOL;
    }
    
    if($gpsAny) {
        echo "  📍 Latest GPS (any trip): Lat=" . $gpsAny->latitude . ", Lng=" . $gpsAny->longitude . ", Trip=" . ($gpsAny->vehicle_request_id ?? 'NULL') . ", Time=" . $gpsAny->created_at . PHP_EOL;
    }
    
    echo PHP_EOL;
}
