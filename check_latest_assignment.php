<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Latest Trip Assignment Check                        ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get the most recent approved trip (last 5)
$recentTrips = App\Models\VehicleRequest::with(['driver', 'employee'])
    ->where('status', 'approved')
    ->orderBy('updated_at', 'desc')
    ->limit(5)
    ->get();

echo "Recent Approved Trips (Last 5):\n\n";

foreach ($recentTrips as $index => $trip) {
    $num = $index + 1;
    echo "#{$num} Trip ID: {$trip->id}\n";
    echo "   Updated: {$trip->updated_at}\n";
    echo "   Status: {$trip->status} / {$trip->trip_status}\n";
    
    if ($trip->driver) {
        $hasPhone = !empty($trip->driver->phone);
        $phoneStatus = $hasPhone ? "✅" : "❌ NO PHONE";
        echo "   Driver: {$trip->driver->name} (ID: {$trip->driver->id})\n";
        echo "   Phone: " . ($trip->driver->phone ?: "NONE") . " {$phoneStatus}\n";
    } else {
        echo "   Driver: ❌ NOT ASSIGNED\n";
    }
    
    if ($trip->employee) {
        echo "   Employee: {$trip->employee->name}\n";
    }
    
    echo "\n";
}

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  Which trip did you just assign?                         ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Check if latest has phone
$latest = $recentTrips->first();
if ($latest && $latest->driver) {
    if (empty($latest->driver->phone)) {
        echo "⚠️  WARNING: Latest assigned driver '{$latest->driver->name}' has NO phone number!\n";
        echo "   This is why no SMS was sent.\n\n";
        echo "Solutions:\n";
        echo "1. Add phone to driver '{$latest->driver->name}' (ID: {$latest->driver->id})\n";
        echo "2. OR assign to drivers with phones:\n";
        echo "   - John (ID: 1) - 0912345678\n";
        echo "   - Makda Nebyu (ID: 5) - 0960190478\n";
    } else {
        echo "✅ Latest driver has phone: {$latest->driver->phone}\n";
        echo "   SMS should have been sent!\n\n";
        echo "Let me try to resend SMS manually...\n\n";
        
        try {
            $smsService = new App\Services\SmsService();
            $result = $smsService->sendTripAssignmentNotification($latest->driver, $latest);
            echo "✅ SMS resent successfully!\n";
            echo "Response: " . json_encode($result) . "\n";
        } catch (Exception $e) {
            echo "❌ SMS failed: " . $e->getMessage() . "\n";
        }
    }
}
