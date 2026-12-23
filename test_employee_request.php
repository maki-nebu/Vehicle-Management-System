<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

// Test query
$request = \Illuminate\Http\Request::capture();

// Get database columns for employee_request table
echo "=== EMPLOYEE_REQUEST TABLE COLUMNS ===\n";
$columns = DB::getSchemaBuilder()->getColumnListing('employee_request');
print_r($columns);
echo "\n";

// Get all drivers
echo "=== ALL DRIVERS ===\n";
$drivers = DB::table('drivers')->select('id', 'name', 'email')->get();
foreach ($drivers as $driver) {
    echo "Driver: ID=$driver->id, Name=$driver->name, Email=$driver->email\n";
}
echo "\n";

// Get employee requests with driver_id
echo "=== EMPLOYEE REQUESTS WITH DRIVER INFO ===\n";
$requests = DB::table('employee_request')->select('id', 'driver_id', 'employee_name', 'start_location', 'end_location', 'start_at', 'purpose')->limit(10)->get();
foreach ($requests as $req) {
    echo "Request: ID=$req->id, DriverID=$req->driver_id, Employee=$req->employee_name, From=$req->start_location, To=$req->end_location\n";
}
echo "\n";

// Check if employee_request has driver_id column
echo "=== CHECK driver_id COLUMN ===\n";
$hasDriverId = in_array('driver_id', DB::getSchemaBuilder()->getColumnListing('employee_request'));
echo "Has driver_id column: " . ($hasDriverId ? "YES" : "NO") . "\n";

// Count records grouped by driver_id
echo "=== EMPLOYEE REQUESTS BY DRIVER_ID ===\n";
$grouped = DB::table('employee_request')->select('driver_id', DB::raw('count(*) as count'))->groupBy('driver_id')->get();
foreach ($grouped as $group) {
    echo "Driver ID: $group->driver_id, Count: $group->count\n";
}
?>
