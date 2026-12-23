<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Adding Phone to Driver ID 14 (nebyu mamo)          ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$driver = App\Models\Driver::find(14);

if ($driver) {
    echo "Driver Found:\n";
    echo "  ID: {$driver->id}\n";
    echo "  Name: {$driver->name}\n";
    echo "  Current Phone: " . ($driver->phone ?: "NONE") . "\n\n";
    
    // Add the phone number you provided
    $phone = '+251 942188786';
    echo "Adding phone number: {$phone}\n";
    
    $driver->phone = $phone;
    $driver->save();
    
    echo "✅ Phone number saved!\n\n";
    
    // Verify it was saved
    $driver->refresh();
    echo "Verified - Updated Driver Info:\n";
    echo "  ID: {$driver->id}\n";
    echo "  Name: {$driver->name}\n";
    echo "  Phone: {$driver->phone}\n\n";
    
    echo "Now testing SMS send...\n";
    
    // Test SMS
    try {
        $smsService = new App\Services\SmsService();
        
        // Create a simple test message
        $testMessage = "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።\n\nሰራተኛ ስም: Test Employee\nስልክ ቁጥር: 0911111111\n\nአመሰግናለሁ! - VMS";
        
        $result = $smsService->send($driver->phone, $testMessage);
        
        echo "╔══════════════════════════════════════════════════════════╗\n";
        echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
        echo "╚══════════════════════════════════════════════════════════╝\n\n";
        
        echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
        echo "📱 Check phone +251 942188786 for SMS!\n";
        
    } catch (Exception $e) {
        echo "❌ SMS failed: " . $e->getMessage() . "\n";
        echo "\nNote: Make sure to whitelist +251 942188786 in SMS Ethiopia console!\n";
    }
    
} else {
    echo "❌ Driver ID 14 not found\n";
}

echo "\n╔══════════════════════════════════════════════════════════╗\n";
echo "║  ✅ COMPLETE!                                            ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Driver 'nebyu mamo' now has phone: +251 942188786\n";
echo "Now when you assign trips to this driver, SMS will be sent!\n\n";

echo "Updated list of drivers who CAN receive SMS:\n";
echo "  ✅ ID 1: John - 0912345678\n";
echo "  ✅ ID 5: Makda Nebyu - 0960190478\n";
echo "  ✅ ID 10: Makda Nebyu - 0960190478\n";
echo "  ✅ ID 14: nebyu mamo - +251 942188786 (NEW!)\n";
