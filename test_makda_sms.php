<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Testing SMS to Makda Nebyu (Known Working)         ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get driver
$driver = App\Models\Driver::find(5); // Makda Nebyu

if (!$driver) {
    echo "❌ Driver 5 not found\n";
    exit;
}

echo "Driver Information:\n";
echo "  ID: {$driver->id}\n";
echo "  Name: {$driver->name}\n";
echo "  Phone in DB: {$driver->phone}\n\n";

// Test phone formatting
$smsService = new App\Services\SmsService();
$reflection = new ReflectionClass($smsService);
$method = $reflection->getMethod('formatPhoneNumber');
$method->setAccessible(true);

$formattedPhone = $method->invoke($smsService, $driver->phone);
echo "Phone Formatting Test:\n";
echo "  Input: {$driver->phone}\n";
echo "  Output (sent to SMS Ethiopia): {$formattedPhone}\n\n";

echo "──────────────────────────────────────────────────────────\n";
echo "Sending Test SMS to Makda Nebyu...\n";
echo "──────────────────────────────────────────────────────────\n\n";

$testMessage = "ሰላም Makda! ይህ የሙከራ መልእክት ነው። የWMS ስርዓት በትክክል እየሰራ ነው። - VMS";

echo "Attempting to connect to SMS Ethiopia...\n";
echo "URL: " . config('services.smsethiopia.url') . "\n";
echo "Phone: {$formattedPhone}\n\n";

try {
    $startTime = microtime(true);
    
    $result = $smsService->send($driver->phone, $testMessage);
    
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "⏱️  Response time: {$duration} seconds\n\n";
    
    echo "Response from SMS Ethiopia:\n";
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    echo "📱 CHECK PHONE: 0960190478\n";
    echo "   You should receive SMS in Amharic!\n\n";
    
    echo "Message sent:\n";
    echo "  '{$testMessage}'\n\n";
    
    echo "Translation:\n";
    echo "  'Hello Makda! This is a test message. The VMS system is working correctly. - VMS'\n\n";
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ✅ CONNECTION TO SMS ETHIOPIA: WORKING!                 ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "Since this phone number works, the issue with nebyu mamo's\n";
    echo "phone is likely that it's not properly whitelisted.\n\n";
    
} catch (Exception $e) {
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ❌ SMS FAILED                                           ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "⏱️  Failed after: {$duration} seconds\n\n";
    
    $errorMsg = $e->getMessage();
    echo "Error: {$errorMsg}\n\n";
    
    // Analyze error
    if (stripos($errorMsg, 'WHITELISTED') !== false) {
        echo "🔴 PROBLEM: Phone number NOT whitelisted\n\n";
        echo "Even Makda's phone (0960190478) is not whitelisted!\n";
        echo "This means you need to whitelist: {$formattedPhone}\n\n";
        
    } elseif (stripos($errorMsg, 'connect') !== false || stripos($errorMsg, 'timeout') !== false) {
        echo "🔴 PROBLEM: Network connection issue\n\n";
        echo "╔══════════════════════════════════════════════════════════╗\n";
        echo "║  ❌ CANNOT CONNECT TO SMS ETHIOPIA SERVER               ║\n";
        echo "╚══════════════════════════════════════════════════════════╝\n\n";
        
        echo "This confirms the network/internet issue.\n\n";
        echo "SOLUTIONS:\n";
        echo "1. Check your internet connection\n";
        echo "2. Try opening https://smsethiopia.com in browser\n";
        echo "3. Wait 5-10 minutes and try again\n";
        echo "4. SMS Ethiopia server might be down\n\n";
        
    } else {
        echo "🔴 UNKNOWN ERROR\n\n";
    }
}

echo "\n──────────────────────────────────────────────────────────\n";
echo "Network Test:\n";
echo "──────────────────────────────────────────────────────────\n";
echo "Try opening this in your browser:\n";
echo "https://smsethiopia.com\n\n";
echo "If it loads → Network OK, SMS server slow\n";
echo "If it doesn't load → Network/Internet problem\n";
