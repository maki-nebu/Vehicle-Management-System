<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== All Drivers with Phone Status ===\n\n";

$drivers = App\Models\Driver::orderBy('id')->get();

echo "Total Drivers: " . $drivers->count() . "\n\n";

foreach ($drivers as $driver) {
    $hasPhone = !empty($driver->phone);
    $status = $hasPhone ? "✅" : "❌";
    $phone = $hasPhone ? $driver->phone : "NO PHONE";
    
    echo "{$status} ID {$driver->id}: {$driver->name}\n";
    echo "   Phone: {$phone}\n";
    echo "   Available: " . ($driver->available ? "Yes" : "No") . "\n\n";
}

echo "\n=== Drivers with Phone Numbers (Can receive SMS) ===\n";
$driversWithPhone = $drivers->filter(function($d) {
    return !empty($d->phone);
});

if ($driversWithPhone->count() > 0) {
    foreach ($driversWithPhone as $driver) {
        echo "  ✅ {$driver->name} (ID: {$driver->id}) - {$driver->phone}\n";
    }
} else {
    echo "  ❌ No drivers with phone numbers!\n";
}

echo "\n=== Drivers WITHOUT Phone Numbers (Cannot receive SMS) ===\n";
$driversWithoutPhone = $drivers->filter(function($d) {
    return empty($d->phone);
});

if ($driversWithoutPhone->count() > 0) {
    foreach ($driversWithoutPhone as $driver) {
        echo "  ❌ {$driver->name} (ID: {$driver->id})\n";
    }
}

echo "\n\n💡 To fix: Edit driver profile in your website and add phone number\n";
echo "   OR use SQL: UPDATE drivers SET phone='0960190478' WHERE id=8;\n";
