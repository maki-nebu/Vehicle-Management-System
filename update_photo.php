<?php

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Update the profile_photo for makda
echo "Updating profile photo for makda@gmail.com...\n";

$updated = DB::table('drivers')
    ->where('email', 'makda@gmail.com')
    ->update(['profile_photo' => 'drivers/makda_profile.jpg']);

echo "Updated " . $updated . " row(s)\n\n";

// Verify
$driver = DB::table('drivers')->where('email', 'makda@gmail.com')->first();
if ($driver) {
    echo "Verification:\n";
    echo "ID: {$driver->id}\n";
    echo "Name: {$driver->name}\n";
    echo "Email: {$driver->email}\n";
    echo "Profile Photo: {$driver->profile_photo}\n";
    echo "File exists: " . (file_exists(__DIR__ . '/storage/app/public/' . $driver->profile_photo) ? 'YES' : 'NO') . "\n";
} else {
    echo "Driver not found\n";
}
?>
