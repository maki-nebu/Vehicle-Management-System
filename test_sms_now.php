<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Testing SMS to Whitelisted Numbers                 ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$smsService = new App\Services\SmsService();

$testNumbers = [
    ['id' => 14, 'name' => 'nebyu mamo', 'phone' => '+251 942188786'],
    ['id' => 5, 'name' => 'Makda Nebyu', 'phone' => '0960190478'],
];

foreach ($testNumbers as $test) {
    echo "──────────────────────────────────────────────────────────\n";
    echo "Testing: {$test['name']} (ID: {$test['id']})\n";
    echo "Phone: {$test['phone']}\n";
    echo "──────────────────────────────────────────────────────────\n";
    
    $driver = App\Models\Driver::find($test['id']);
    
    if ($driver) {
        echo "Driver found in database\n";
        echo "Database phone: {$driver->phone}\n\n";
        
        $testMessage = "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።\n\nሰራተኛ ስም: Test Employee\nስልክ ቁጥር: 0911111111\n\nአመሰግናለሁ! - VMS";
        
        echo "Sending SMS...\n";
        
        try {
            $result = $smsService->send($driver->phone, $testMessage);
            
            echo "✅ SMS SENT SUCCESSFULLY!\n";
            echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
            echo "📱 Check phone {$driver->phone} for message!\n\n";
            
        } catch (Exception $e) {
            echo "❌ SMS FAILED!\n";
            echo "Error: " . $e->getMessage() . "\n\n";
            
            // Check specific error types
            if (stripos($e->getMessage(), 'WHITELISTED') !== false) {
                echo "⚠️  Issue: Phone number NOT whitelisted in SMS Ethiopia\n";
                echo "   Solution: Whitelist {$driver->phone} in SMS Ethiopia dashboard\n\n";
            } elseif (stripos($e->getMessage(), 'connect') !== false || stripos($e->getMessage(), 'timeout') !== false) {
                echo "⚠️  Issue: Network connection problem to SMS Ethiopia\n";
                echo "   Solution: Check internet connection or try again\n\n";
            }
        }
    } else {
        echo "❌ Driver not found in database\n\n";
    }
}

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Checking Latest Logs                                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$logFile = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $smsLines = array_filter($lines, function($line) {
        return stripos($line, 'SMS') !== false;
    });
    
    $recentSms = array_slice($smsLines, -3);
    
    if (!empty($recentSms)) {
        echo "RECENT SMS LOGS (Last 3):\n";
        foreach ($recentSms as $line) {
            echo $line;
        }
    }
}

echo "\n";
