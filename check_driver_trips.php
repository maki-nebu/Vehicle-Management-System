<?php

require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Http\Kernel::class)->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== Driver Trips Check ===\n\n";

// 1. Find driver by email
echo "1. Finding driver by email 'ayu@gmail.com'...\n";
$driver = DB::table('drivers')->where('email', 'ayu@gmail.com')->first();

if ($driver) {
    echo "   Found! Driver ID: {$driver->id}\n";
    echo "   Name: {$driver->name}\n";
    echo "   Email: {$driver->email}\n\n";
    
    $driverId = $driver->id;
    
    // 2. Check assigned work (approved only)
    echo "2. Checking ASSIGNED WORK (approved status)...\n";
    $assignedWork = DB::table('employee_requests')
        ->where('driver_id', $driverId)
        ->where('status', 'approved')
        ->orderBy('start_at', 'desc')
        ->get();
    
    echo "   Found: " . count($assignedWork) . " approved requests\n";
    foreach ($assignedWork as $req) {
        echo "   - ID: {$req->id}, Status: {$req->status}, From: {$req->start_location} To: {$req->end_location}\n";
    }
    echo "\n";
    
    // 3. Check ALL trips (all statuses)
    echo "3. Checking ALL TRIPS (all statuses)...\n";
    $allTrips = DB::table('employee_requests')
        ->where('driver_id', $driverId)
        ->orderBy('start_at', 'desc')
        ->get();
    
    echo "   Found: " . count($allTrips) . " total requests\n";
    foreach ($allTrips as $trip) {
        echo "   - ID: {$trip->id}, Status: {$trip->status}, Trip Status: {$trip->trip_status}\n";
        echo "     From: {$trip->start_location} → {$trip->end_location}\n";
        echo "     Time: {$trip->trip_start_time} to {$trip->trip_end_time}\n";
    }
    echo "\n";
    
    // 4. Test API endpoint
    echo "4. Testing API response...\n";
    $apiUrl = "http://192.168.246.201:8000/api/mobile/drivers/{$driverId}/trips";
    echo "   URL: $apiUrl\n";
    
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "   HTTP Code: $httpCode\n";
    echo "   Response:\n";
    $decoded = json_decode($response, true);
    echo "   " . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
    
    // 5. Check vehicle data
    if (count($allTrips) > 0) {
        echo "5. Vehicle data for trips...\n";
        foreach ($allTrips as $trip) {
            $vehicle = DB::table('cars')->where('id', $trip->vehicle_id)->first();
            echo "   Vehicle ID {$trip->vehicle_id}: " . ($vehicle ? $vehicle->name . " ({$vehicle->plate_number})" : "NOT FOUND") . "\n";
        }
    }
    
} else {
    echo "   ERROR: Driver not found with email 'ayu@gmail.com'\n\n";
    
    echo "2. Listing all drivers:\n";
    $allDrivers = DB::table('drivers')->select('id', 'name', 'email')->get();
    foreach ($allDrivers as $d) {
        echo "   ID: {$d->id}, Name: {$d->name}, Email: {$d->email}\n";
    }
}

?>
