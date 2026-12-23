<?php
// Load Laravel
require __DIR__ . '/../../../Vehicle Management System/Vehicle Management System/Vehicle Management System/Vehicle Management System/bootstrap/app.php';
$app = require __DIR__ . '/../../../Vehicle Management System/Vehicle Management System/Vehicle Management System/Vehicle Management System/bootstrap/app.php';

use Illuminate\Support\Facades\DB;

// Get makda driver
$driver = DB::table('drivers')->where('email', 'makda@gmail.com')->first();

if ($driver) {
    echo "Found driver:\n";
    echo "ID: " . $driver->id . "\n";
    echo "Name: " . $driver->name . "\n";
    echo "Email: " . $driver->email . "\n";
    echo "Profile Photo in DB: " . ($driver->profile_photo ?? 'NULL') . "\n";
} else {
    echo "Driver not found\n";
}
?>
