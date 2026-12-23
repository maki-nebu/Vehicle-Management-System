<?php

// Test 1: Find driver by email
echo "=== TEST 1: Find driver by email 'ayu@gmail.com' ===\n";
$driver = DB::table('drivers')->where('email', 'ayu@gmail.com')->first();
if ($driver) {
    echo "Driver found:\n";
    echo "ID: " . $driver->id . "\n";
    echo "Name: " . $driver->name . "\n";
    echo "Email: " . $driver->email . "\n";
} else {
    echo "Driver NOT found!\n";
}

echo "\n=== TEST 2: Check all drivers ===\n";
$allDrivers = DB::table('drivers')->select('id', 'name', 'email')->get();
echo "Total drivers: " . count($allDrivers) . "\n";
foreach ($allDrivers as $d) {
    echo "ID: " . $d->id . ", Name: " . $d->name . ", Email: " . $d->email . "\n";
}

if ($driver) {
    echo "\n=== TEST 3: Check assigned work for driver " . $driver->id . " ===\n";
    $trips = DB::table('employee_requests')
        ->where('driver_id', $driver->id)
        ->select('id', 'driver_id', 'employee_id', 'vehicle_id', 'start_location', 'end_location', 'trip_status', 'status')
        ->get();
    echo "Total employee_requests for this driver: " . count($trips) . "\n";
    foreach ($trips as $trip) {
        echo "ID: " . $trip->id . ", Driver: " . $trip->driver_id . ", Status: " . $trip->trip_status . ", Request Status: " . $trip->status . "\n";
    }

    echo "\n=== TEST 4: Check APPROVED assigned work for driver " . $driver->id . " ===\n";
    $approvedTrips = DB::table('employee_requests')
        ->where('driver_id', $driver->id)
        ->where('status', 'approved')
        ->select('id', 'driver_id', 'start_location', 'end_location', 'trip_status', 'status')
        ->get();
    echo "Total APPROVED employee_requests: " . count($approvedTrips) . "\n";
    foreach ($approvedTrips as $trip) {
        echo "ID: " . $trip->id . ", Trip Status: " . $trip->trip_status . "\n";
    }

    echo "\n=== TEST 5: Check fuel requests for driver " . $driver->id . " ===\n";
    if (DB::getSchemaBuilder()->hasTable('fuel_requests')) {
        $fuelReqs = DB::table('fuel_requests')
            ->where('driver_id', $driver->id)
            ->select('id', 'driver_id', 'car_name', 'liters', 'status', 'requested_at')
            ->get();
        echo "Total fuel requests: " . count($fuelReqs) . "\n";
        foreach ($fuelReqs as $req) {
            echo "ID: " . $req->id . ", Car: " . $req->car_name . ", Status: " . $req->status . "\n";
        }
    } else {
        echo "fuel_requests table does not exist!\n";
    }
}
?>
