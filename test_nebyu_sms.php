<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Testing SMS to nebyu mamo                           ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get driver
$driver = App\Models\Driver::find(14);

if (!$driver) {
    echo "❌ Driver 14 not found\n";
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
echo "Sending Test SMS...\n";
echo "──────────────────────────────────────────────────────────\n\n";

$testMessage = "ሰላም! ይህ የሙከራ መልእክት ነው። SMS ከ nebyu mamo ተልኳል። - VMS";

try {
    $result = $smsService->send($driver->phone, $testMessage);
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "Response from SMS Ethiopia:\n";
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    echo "📱 CHECK PHONE: +251 942188786\n";
    echo "   You should receive SMS in Amharic!\n\n";
    
    echo "Message sent:\n";
    echo "  '{$testMessage}'\n\n";
    
    echo "Translation:\n";
    echo "  'Hello! This is a test message. SMS sent to nebyu mamo. - VMS'\n\n";
    
} catch (Exception $e) {
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ❌ SMS FAILED                                           ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    $errorMsg = $e->getMessage();
    echo "Error: {$errorMsg}\n\n";
    
    // Analyze error
    if (stripos($errorMsg, 'WHITELISTED') !== false) {
        echo "🔴 PROBLEM: Phone number NOT whitelisted\n\n";
        echo "The number {$formattedPhone} is not whitelisted in SMS Ethiopia.\n\n";
        echo "SOLUTION:\n";
        echo "1. Go to: https://smsethiopia.com\n";
        echo "2. Login: makdanebyu60@gmail.com\n";
        echo "3. Find 'Whitelisted Numbers' or 'Recipients'\n";
        echo "4. Add this exact format: {$formattedPhone}\n";
        echo "5. Click VERIFY/CONFIRM if there's a button\n";
        echo "6. Wait 2-3 minutes\n";
        echo "7. Try again\n\n";
        
    } elseif (stripos($errorMsg, 'connect') !== false || stripos($errorMsg, 'timeout') !== false) {
        echo "🔴 PROBLEM: Network connection issue\n\n";
        echo "Cannot connect to SMS Ethiopia server.\n\n";
        echo "SOLUTION:\n";
        echo "1. Check internet connection\n";
        echo "2. Try again in 1-2 minutes\n";
        echo "3. SMS Ethiopia server might be slow/down\n\n";
        
    } elseif (stripos($errorMsg, 'API') !== false || stripos($errorMsg, 'key') !== false) {
        echo "🔴 PROBLEM: API key issue\n\n";
        echo "SOLUTION:\n";
        echo "1. Verify API key in .env is correct\n";
        echo "2. Check SMS Ethiopia dashboard for key status\n\n";
        
    } else {
        echo "🔴 UNKNOWN ERROR\n\n";
        echo "Check storage/logs/laravel.log for details\n\n";
    }
}

echo "──────────────────────────────────────────────────────────\n";
echo "Checking SMS Ethiopia Configuration:\n";
echo "──────────────────────────────────────────────────────────\n";
echo "API Key: " . config('services.smsethiopia.key') . "\n";
echo "API URL: " . config('services.smsethiopia.url') . "\n\n";

echo "Phone numbers you said are whitelisted:\n";
echo "  - 251942188786\n";
echo "  - 251960190478\n\n";

echo "Phone we're trying to send to:\n";
echo "  - {$formattedPhone}\n\n";

if ($formattedPhone === '251942188786') {
    echo "✅ MATCH! Phone format matches your whitelist!\n";
} else {
    echo "❌ MISMATCH! Phone format doesn't match!\n";
    echo "   You whitelisted: 251942188786\n";
    echo "   We're sending to: {$formattedPhone}\n";
}
