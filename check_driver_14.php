<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Checking ALL Drivers                                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$drivers = App\Models\Driver::orderBy('id')->get();

echo "TOTAL DRIVERS: {$drivers->count()}\n\n";

foreach ($drivers as $driver) {
    $hasPhone = !empty($driver->phone);
    $status = $hasPhone ? "✅" : "❌";
    $phone = $hasPhone ? $driver->phone : "NO PHONE";
    
    echo "{$status} ID {$driver->id}: {$driver->name}\n";
    echo "   Phone: {$phone}\n";
    echo "   Available: " . ($driver->available ? "Yes" : "No") . "\n\n";
}

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  ✅ DRIVERS WHO CAN RECEIVE SMS                          ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$driversWithPhone = $drivers->filter(function($d) {
    return !empty($d->phone);
});

foreach ($driversWithPhone as $driver) {
    echo "✅ ID {$driver->id}: {$driver->name} - {$driver->phone}\n";
}

echo "\n╔══════════════════════════════════════════════════════════╗\n";
echo "║  ❌ DRIVERS WHO CANNOT RECEIVE SMS                       ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$driversWithoutPhone = $drivers->filter(function($d) {
    return empty($d->phone);
});

foreach ($driversWithoutPhone as $driver) {
    echo "❌ ID {$driver->id}: {$driver->name}\n";
}

echo "\n";
