<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Detailed SMS Test - nebyu mamo                      ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Testing API directly with exact format...\n\n";

// Test with different phone formats
$phoneFormats = [
    '251942188786',
    '+251942188786',
    '0942188786',
    '942188786',
];

$apiKey = config('services.smsethiopia.key');
$apiUrl = config('services.smsethiopia.url');

echo "API Configuration:\n";
echo "  Key: {$apiKey}\n";
echo "  URL: {$apiUrl}\n\n";

foreach ($phoneFormats as $phone) {
    echo "──────────────────────────────────────────────────────────\n";
    echo "Testing format: {$phone}\n";
    echo "──────────────────────────────────────────────────────────\n";
    
    try {
        $client = new \GuzzleHttp\Client([
            'verify' => false,
            'timeout' => 30,
        ]);

        $response = $client->post($apiUrl, [
            'headers' => [
                'KEY' => $apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'msisdn' => $phone,
                'text' => 'Test message to nebyu mamo - VMS',
            ],
        ]);

        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        
        echo "✅ SUCCESS!\n";
        echo "Status: {$statusCode}\n";
        echo "Response: {$body}\n\n";
        echo "📱 Check phone +251 942188786 for SMS!\n\n";
        break; // Success, no need to try other formats
        
    } catch (\GuzzleHttp\Exception\ClientException $e) {
        $statusCode = $e->getResponse()->getStatusCode();
        $body = $e->getResponse()->getBody()->getContents();
        
        echo "❌ FAILED with status {$statusCode}\n";
        echo "Response: {$body}\n\n";
        
        $decoded = json_decode($body, true);
        if (isset($decoded['error_message'])) {
            echo "Error Message: {$decoded['error_message']}\n";
            
            if (stripos($decoded['error_message'], 'WHITELISTED') !== false) {
                echo "⚠️  This format ({$phone}) is NOT whitelisted\n";
            }
        }
        echo "\n";
        
    } catch (Exception $e) {
        echo "❌ FAILED: " . $e->getMessage() . "\n\n";
    }
}

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      SMS Ethiopia Starter Plan Limitation                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Your API key is on 'STARTER' (default) campaign.\n\n";

echo "SMS Ethiopia Starter Plan Requirements:\n";
echo "1. ✅ You MUST whitelist/verify numbers in dashboard\n";
echo "2. ✅ Numbers must be VERIFIED (not just added)\n";
echo "3. ✅ May need to send verification code to phone\n";
echo "4. ⚠️  Limited to verified numbers only\n\n";

echo "To send to ANY number without whitelisting:\n";
echo "→ You need to UPGRADE to PAID plan\n";
echo "→ Purchase credits/package\n";
echo "→ Use PRODUCTION API key (not starter key)\n\n";

echo "──────────────────────────────────────────────────────────\n";
echo "VERIFICATION STEPS IN SMS ETHIOPIA:\n";
echo "──────────────────────────────────────────────────────────\n";
echo "1. Login: https://smsethiopia.com\n";
echo "2. Go to: Dashboard → Recipients or Test Numbers\n";
echo "3. Look for: 251942188786\n";
echo "4. Status should be: 'Verified' or 'Active'\n";
echo "5. If status is 'Pending': Click VERIFY button\n";
echo "6. Enter verification code sent to phone\n";
echo "7. Status changes to 'Verified' ✅\n";
echo "8. Wait 2-3 minutes\n";
echo "9. Try again\n\n";

echo "OR\n\n";

echo "ALTERNATIVE: Use Makda's phone for testing\n";
echo "Since 0960190478 is already verified and working,\n";
echo "you can use that for all your tests until you\n";
echo "upgrade to paid plan or properly verify other numbers.\n\n";
