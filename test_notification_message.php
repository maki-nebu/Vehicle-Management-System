<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      SMS Notification Messages - Examples                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "When Vehicle Manager assigns a trip, they will see:\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "Scenario 1: Driver WITH Phone (Makda Nebyu)\n";
echo "─────────────────────────────────────────────────────────\n";
$driver1 = App\Models\Driver::find(5); // Makda
echo "✅ Success Message:\n";
echo "   'Request approved and assigned to driver {$driver1->name}.\n";
echo "    SMS notification sent to driver {$driver1->name} ({$driver1->phone}).'\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "Scenario 2: Driver WITHOUT Phone (mamo)\n";
echo "─────────────────────────────────────────────────────────\n";
$driver2 = App\Models\Driver::find(8); // mamo
echo "⚠️  Warning Message:\n";
echo "   'Request approved and assigned to driver {$driver2->name}.\n";
echo "    Warning: Driver {$driver2->name} has no phone number. SMS not sent.'\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "Scenario 3: SMS Send Failed\n";
echo "─────────────────────────────────────────────────────────\n";
echo "❌ Error Message:\n";
echo "   'Request approved and assigned to driver John.\n";
echo "    SMS sending failed. Check logs for details.'\n\n";

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  ✅ Notification System Updated!                         ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Now when you assign a trip:\n";
echo "1. You'll see if SMS was sent successfully\n";
echo "2. You'll see the driver's phone number\n";
echo "3. You'll get a warning if driver has no phone\n";
echo "4. You'll know if SMS failed\n\n";

echo "Try it now:\n";
echo "1. Go to VMS website\n";
echo "2. Assign a trip to Makda Nebyu (ID: 5)\n";
echo "3. You'll see: 'Request approved... SMS notification sent to driver Makda Nebyu (0960190478)'\n";
