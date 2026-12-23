<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      SMS Ethiopia Configuration Check                    ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Check 1: URL
echo "✓ Check 1: API URL\n";
$url = config('services.smsethiopia.url');
echo "  Result: " . ($url ?: 'NULL') . "\n";

if ($url === 'https://smsethiopia.com/api/sms/send') {
    echo "  Status: ✅ CORRECT\n\n";
} else {
    echo "  Status: ❌ INCORRECT\n";
    echo "  Expected: https://smsethiopia.com/api/sms/send\n\n";
}

// Check 2: API Key exists (without showing it)
echo "✓ Check 2: API Key\n";
$keyExists = !empty(config('services.smsethiopia.key'));
echo "  Exists: " . ($keyExists ? 'true' : 'false') . "\n";

if ($keyExists) {
    $key = config('services.smsethiopia.key');
    $keyLength = strlen($key);
    $keyPreview = substr($key, 0, 10) . '...' . substr($key, -4);
    echo "  Preview: {$keyPreview}\n";
    echo "  Length: {$keyLength} characters\n";
    echo "  Status: ✅ LOADED\n\n";
} else {
    echo "  Status: ❌ NOT LOADED\n\n";
}

// Summary
echo "╔══════════════════════════════════════════════════════════╗\n";
if ($url === 'https://smsethiopia.com/api/sms/send' && $keyExists) {
    echo "║  ✅ Configuration Checks: PASSED                         ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    echo "🎉 Ready for SMS testing!\n\n";
    echo "Next: Test SMS with approved phone number\n";
} else {
    echo "║  ❌ Configuration Checks: FAILED                         ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    echo "Please check .env and config/services.php\n";
}
