<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== SMS Ethiopia Test Script ===\n\n";

// Test 1: Check configuration
echo "1. Configuration Check:\n";
echo "   API Key: " . config('services.smsethiopia.key') . "\n";
echo "   API URL: " . config('services.smsethiopia.url') . "\n\n";

// Test 2: Check driver phone numbers
echo "2. Driver Phone Numbers (first 5):\n";
$drivers = App\Models\Driver::select('id', 'name', 'phone')->limit(5)->get();
foreach ($drivers as $driver) {
    echo "   ID {$driver->id}: {$driver->name} - {$driver->phone}\n";
}
echo "\n";

// Test 3: Test phone formatting
echo "3. Phone Formatting Test:\n";
$smsService = new App\Services\SmsService();
$testPhones = ['0912345678', '+251912345678', '251912345678', '0911234567'];
$reflection = new ReflectionClass($smsService);
$method = $reflection->getMethod('formatPhoneNumber');
$method->setAccessible(true);

foreach ($testPhones as $phone) {
    $formatted = $method->invoke($smsService, $phone);
    echo "   {$phone} -> {$formatted}\n";
}
echo "\n";

// Test 4: Send test SMS (uncomment to send)
echo "4. SMS Send Test:\n";
echo "   Would you like to send a test SMS? (y/n): ";
$handle = fopen("php://stdin", "r");
$line = trim(fgets($handle));
fclose($handle);

if ($line === 'y' || $line === 'Y') {
    echo "   Enter phone number (e.g., 0912345678): ";
    $handle = fopen("php://stdin", "r");
    $phone = trim(fgets($handle));
    fclose($handle);
    
    try {
        echo "   Sending test SMS to {$phone}...\n";
        $result = $smsService->send($phone, "ሰላም! ይህ የሙከራ መልእክት ነው። - VMS");
        echo "   ✅ SMS sent successfully!\n";
        echo "   Response: " . json_encode($result) . "\n";
    } catch (Exception $e) {
        echo "   ❌ SMS failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "   Skipped.\n";
}

echo "\n=== Check Laravel logs at storage/logs/laravel.log for details ===\n";
