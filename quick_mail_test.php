<?php

use Illuminate\Support\Facades\Mail;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing single email sending...\n";

try {
    Mail::raw('Rate Limit Test', function ($msg) {
        $msg->to('test@example.com')
            ->subject('Test ' . time());
    });
    echo "Mail SENT successfully.\n";
} catch (\Exception $e) {
    echo "Mail FAILED: " . $e->getMessage() . "\n";
}
