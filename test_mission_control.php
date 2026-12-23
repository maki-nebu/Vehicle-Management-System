<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== MISSION CONTROL DEBUG ===" . PHP_EOL . PHP_EOL;

// Check active trips
$activeVTrips = \App\Models\VehicleRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();
echo "Active VehicleRequest trips (status=approved, trip_status=started): " . $activeVTrips->count() . PHP_EOL;

$activeETrips = \App\Models\EmployeeRequest::where('status', 'approved')
    ->where('trip_status', 'started')
    ->with(['vehicle', 'driver'])
    ->get();
echo "Active EmployeeRequest trips (status=approved, trip_status=started): " . $activeETrips->count() . PHP_EOL;

// Check all trip statuses
echo PHP_EOL . "All VehicleRequest trip_status values:" . PHP_EOL;
$statuses = \App\Models\VehicleRequest::select('trip_status')
    ->distinct()
    ->pluck('trip_status');
foreach($statuses as $status) {
    $count = \App\Models\VehicleRequest::where('trip_status', $status)->count();
    echo "  trip_status = " . ($status ?? 'NULL') . " : " . $count . " trips" . PHP_EOL;
}

// Check recent GPS locations
echo PHP_EOL . "Recent GPS locations (last 10):" . PHP_EOL;
$locations = \App\Models\DriverLocation::orderBy('created_at', 'desc')
    ->take(10)
    ->get();
foreach($locations as $loc) {
    echo "  ID: " . $loc->id . ", Driver: " . $loc->driver_id . ", Trip: " . ($loc->vehicle_request_id ?? 'NULL') . ", Lat/Lng: " . $loc->latitude . "/" . $loc->longitude . ", Time: " . $loc->created_at . PHP_EOL;
}

// Check if there are any trips with GPS data (regardless of status)
echo PHP_EOL . "Checking trips with GPS data:" . PHP_EOL;
$tripsWithGPS = \App\Models\VehicleRequest::where('status', 'approved')
    ->whereHas('driver', function($q) {
        $q->whereHas('locations');
    })
    ->with(['vehicle', 'driver'])
    ->take(5)
    ->get();
foreach($tripsWithGPS as $trip) {
    $latestLoc = \App\Models\DriverLocation::where('driver_id', $trip->driver_id)
        ->where('vehicle_request_id', $trip->id)
        ->orderBy('created_at', 'desc')
        ->first();
    echo "  Trip ID: " . $trip->id . ", Status: " . $trip->status . ", Trip Status: " . ($trip->trip_status ?? 'NULL') . ", Driver: " . ($trip->driver->name ?? 'N/A') . ", Vehicle: " . ($trip->vehicle->plate_number ?? 'N/A');
    if($latestLoc) {
        echo ", Latest GPS: " . $latestLoc->latitude . "/" . $latestLoc->longitude . " at " . $latestLoc->created_at;
    }
    echo PHP_EOL;
}
