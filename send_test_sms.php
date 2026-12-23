<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║           SMS Ethiopia Test - Sending SMS                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get driver
$driver = App\Models\Driver::find(5); // Makda Nebyu

echo "Driver Information:\n";
echo "  ID: {$driver->id}\n";
echo "  Name: {$driver->name}\n";
echo "  Phone: {$driver->phone}\n\n";

// Prepare test message in Amharic
$testMessage = "ሰላም! ይህ የሙከራ መልእክት ነው። SMS Ethiopia የሚሰራ ከሆነ ይህንን መልእክት ያገኛሉ። - VMS";

echo "Test Message:\n";
echo "  {$testMessage}\n\n";

echo "Sending SMS...\n\n";

try {
    $smsService = new App\Services\SmsService();
    $result = $smsService->send($driver->phone, $testMessage);
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "Response:\n";
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    echo "📱 Check phone 0960190478 for the SMS message!\n\n";
    
    echo "Message Translation:\n";
    echo "  'Hello! This is a test message. If SMS Ethiopia is working,\n";
    echo "   you will receive this message. - VMS'\n\n";
    
} catch (Exception $e) {
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ❌ SMS FAILED                                           ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "Error: " . $e->getMessage() . "\n\n";
    
    // Check common issues
    if (strpos($e->getMessage(), 'Unauthorized') !== false || 
        strpos($e->getMessage(), '403') !== false) {
        echo "⚠️  Possible Issue: Phone number not whitelisted\n";
        echo "   → Go to SMS Ethiopia console and add 0960190478 to whitelist\n\n";
    }
    
    if (strpos($e->getMessage(), 'Invalid API key') !== false || 
        strpos($e->getMessage(), '401') !== false) {
        echo "⚠️  Possible Issue: API key incorrect\n";
        echo "   → Check your SMS Ethiopia account for the correct API key\n\n";
    }
}

echo "Check detailed logs:\n";
echo "  storage/logs/laravel.log\n";
