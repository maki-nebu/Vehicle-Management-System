<?php
// This script updates the driver profile photo path in the database

// Laravel bootstrap
$base_path = 'c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System';
require $base_path . '\bootstrap\autoload.php';
$app = require $base_path . '\bootstrap\app.php';

use Illuminate\Support\Facades\DB;

// Check current profile_photo for makda
$driver = DB::table('drivers')->where('email', 'makda@gmail.com')->first();
echo "Current profile_photo: " . ($driver->profile_photo ?? 'NULL') . "\n\n";

// Update to the correct path
$updated = DB::table('drivers')
    ->where('email', 'makda@gmail.com')
    ->update(['profile_photo' => 'drivers/makda_profile.jpg']);

echo "Updated " . $updated . " row(s)\n\n";

// Verify update
$driver = DB::table('drivers')->where('email', 'makda@gmail.com')->first();
echo "New profile_photo: " . ($driver->profile_photo ?? 'NULL') . "\n";
?>
