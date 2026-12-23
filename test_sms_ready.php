<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔══════════════════════════════════════════════════════════╗\n";
echo "║         SMS Ethiopia - Readiness Check                  ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$allGood = true;

// Check 1: Configuration
echo "✓ Configuration:\n";
$apiKey = config('services.smsethiopia.key');
$apiUrl = config('services.smsethiopia.url');

if ($apiKey === '5G6ZO5MJMVHNOY5CB24D5UUUD27AGL80NXPTK6IY') {
    echo "  ✅ API Key configured correctly\n";
} else {
    echo "  ❌ API Key mismatch or missing\n";
    $allGood = false;
}

if ($apiUrl === 'https://smsethiopia.com/api/sms/send') {
    echo "  ✅ API URL configured correctly\n";
} else {
    echo "  ❌ API URL incorrect\n";
    $allGood = false;
}

echo "\n";

// Check 2: Service Class
echo "✓ Service Class:\n";
if (class_exists('App\Services\SmsService')) {
    echo "  ✅ SmsService class exists\n";
    
    $smsService = new App\Services\SmsService();
    $reflection = new ReflectionClass($smsService);
    
    if ($reflection->hasMethod('send')) {
        echo "  ✅ send() method exists\n";
    } else {
        echo "  ❌ send() method missing\n";
        $allGood = false;
    }
    
    if ($reflection->hasMethod('sendTripAssignmentNotification')) {
        echo "  ✅ sendTripAssignmentNotification() method exists\n";
    } else {
        echo "  ❌ sendTripAssignmentNotification() method missing\n";
        $allGood = false;
    }
} else {
    echo "  ❌ SmsService class not found\n";
    $allGood = false;
}

echo "\n";

// Check 3: Integration Point
echo "✓ Integration:\n";
$controllerPath = __DIR__ . '/app/Http/Controllers/VehicleRequestController.php';
$controllerContent = file_get_contents($controllerPath);

if (strpos($controllerContent, 'new \App\Services\SmsService()') !== false) {
    echo "  ✅ SMS integration in VehicleRequestController::approve()\n";
} else {
    echo "  ❌ SMS integration missing in controller\n";
    $allGood = false;
}

echo "\n";

// Check 4: Drivers with phones
echo "✓ Drivers with Phone Numbers:\n";
$driversWithPhones = App\Models\Driver::whereNotNull('phone')
    ->where('phone', '!=', '')
    ->get();

if ($driversWithPhones->count() > 0) {
    echo "  ✅ Found {$driversWithPhones->count()} driver(s) with phone numbers:\n";
    foreach ($driversWithPhones as $driver) {
        echo "     - ID {$driver->id}: {$driver->name} ({$driver->phone})\n";
    }
} else {
    echo "  ❌ No drivers with phone numbers found\n";
    $allGood = false;
}

echo "\n";

// Check 5: Recent trips
echo "✓ Recent Approved Trips:\n";
$recentTrips = App\Models\VehicleRequest::where('status', 'approved')
    ->whereNotNull('driver_id')
    ->with('driver')
    ->orderBy('id', 'desc')
    ->limit(3)
    ->get();

if ($recentTrips->count() > 0) {
    echo "  ✅ Found {$recentTrips->count()} recent approved trip(s):\n";
    foreach ($recentTrips as $trip) {
        $driverInfo = $trip->driver ? "{$trip->driver->name} ({$trip->driver->phone})" : "No driver";
        echo "     - Trip #{$trip->id}: {$driverInfo}\n";
    }
} else {
    echo "  ⚠️  No recent approved trips found\n";
}

echo "\n";
echo "╔══════════════════════════════════════════════════════════╗\n";

if ($allGood) {
    echo "║  ✅ ALL CHECKS PASSED!                                   ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "🔴 NEXT STEP: Whitelist phone numbers in SMS Ethiopia console\n";
    echo "   → Go to: https://smsethiopia.com\n";
    echo "   → Login: makdanebyu60@gmail.com\n";
    echo "   → Console → API Keys → Add phones to whitelist\n\n";
    
    echo "📱 Phones to whitelist:\n";
    foreach ($driversWithPhones as $driver) {
        echo "   - {$driver->phone} ({$driver->name})\n";
    }
    
    echo "\n🧪 Then test with:\n";
    echo "   php artisan tinker\n";
    echo "   app(App\\Services\\SmsService::class)->send('{$driversWithPhones->first()->phone}', 'Test');\n\n";
    
} else {
    echo "║  ❌ SOME CHECKS FAILED - Review errors above            ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
}
