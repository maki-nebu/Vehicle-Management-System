<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Adding Phone to Mamo Driver ===\n\n";

$driver = App\Models\Driver::find(8);

if ($driver) {
    $driver->phone = '0911223344'; // Change this to real phone number
    $driver->save();
    
    echo "✅ Phone number added!\n";
    echo "   Driver: {$driver->name}\n";
    echo "   Phone: {$driver->phone}\n\n";
    
    // Now test SMS
    echo "=== Testing SMS to Mamo ===\n";
    try {
        $smsService = new App\Services\SmsService();
        $testMessage = "ሰላም! ይህ የሙከራ መልእክት ነው። - VMS";
        $result = $smsService->send($driver->phone, $testMessage);
        echo "✅ SMS sent successfully!\n";
        echo "Response: " . json_encode($result) . "\n";
    } catch (Exception $e) {
        echo "❌ SMS failed: " . $e->getMessage() . "\n";
        echo "\n⚠️  Remember to whitelist this phone number in SMS Ethiopia console!\n";
    }
} else {
    echo "❌ Driver not found\n";
}
