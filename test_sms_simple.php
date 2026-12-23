<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== SMS Ethiopia Test Script ===\n\n";

// Test 1: Check configuration
echo "1. Configuration:\n";
echo "   API Key: " . config('services.smsethiopia.key') . "\n";
echo "   API URL: " . config('services.smsethiopia.url') . "\n\n";

// Test 2: Check driver phone numbers
echo "2. Driver Phone Numbers:\n";
$drivers = App\Models\Driver::whereNotNull('phone')->where('phone', '!=', '')->limit(10)->get();
foreach ($drivers as $driver) {
    echo "   ID {$driver->id}: {$driver->name} - {$driver->phone}\n";
}
echo "\n";

// Test 3: Test phone formatting
echo "3. Phone Formatting:\n";
$smsService = new App\Services\SmsService();
$reflection = new ReflectionClass($smsService);
$method = $reflection->getMethod('formatPhoneNumber');
$method->setAccessible(true);

$testPhone = '0912345678';
$formatted = $method->invoke($smsService, $testPhone);
echo "   {$testPhone} -> {$formatted}\n\n";

// Test 4: Check recent vehicle requests with drivers
echo "4. Recent Approved Trips with Drivers:\n";
$requests = App\Models\VehicleRequest::with(['driver', 'employee'])
    ->where('status', 'approved')
    ->whereNotNull('driver_id')
    ->orderBy('id', 'desc')
    ->limit(3)
    ->get();

foreach ($requests as $req) {
    echo "   Request #{$req->id}:\n";
    echo "     Driver: " . ($req->driver ? $req->driver->name . " ({$req->driver->phone})" : "None") . "\n";
    echo "     Employee: " . ($req->employee ? $req->employee->name : "None") . "\n";
    echo "     Status: {$req->status} / Trip: {$req->trip_status}\n\n";
}

echo "=== To test SMS sending, use this command: ===\n";
echo "php artisan tinker\n";
echo "Then run: app(App\\Services\\SmsService::class)->send('0960190478', 'Test message');\n\n";

echo "=== Check logs: ===\n";
echo "storage/logs/laravel.log\n";
