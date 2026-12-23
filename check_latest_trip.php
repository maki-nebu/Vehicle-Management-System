<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Latest Approved Trip Check ===\n\n";

// Get the most recent approved trip
$latestTrip = App\Models\VehicleRequest::with(['driver', 'employee'])
    ->where('status', 'approved')
    ->orderBy('updated_at', 'desc')
    ->first();

if ($latestTrip) {
    echo "Latest Approved Trip:\n";
    echo "  Trip ID: {$latestTrip->id}\n";
    echo "  Status: {$latestTrip->status}\n";
    echo "  Trip Status: {$latestTrip->trip_status}\n";
    echo "  Updated At: {$latestTrip->updated_at}\n\n";
    
    if ($latestTrip->driver) {
        echo "Driver Info:\n";
        echo "  ID: {$latestTrip->driver->id}\n";
        echo "  Name: {$latestTrip->driver->name}\n";
        echo "  Phone: " . ($latestTrip->driver->phone ?: "❌ NO PHONE NUMBER") . "\n\n";
    } else {
        echo "❌ No driver assigned to this trip\n\n";
    }
    
    if ($latestTrip->employee) {
        echo "Employee Info:\n";
        echo "  Name: {$latestTrip->employee->name}\n";
        echo "  Phone: " . ($latestTrip->employee->phone ?: "N/A") . "\n\n";
    }
} else {
    echo "❌ No approved trips found\n\n";
}

// Check if SmsService was called
echo "Checking if SMS code exists in controller...\n";
$controllerPath = __DIR__ . '/app/Http/Controllers/VehicleRequestController.php';
$content = file_get_contents($controllerPath);

if (strpos($content, 'SmsService') !== false) {
    echo "✅ SMS code found in VehicleRequestController\n";
} else {
    echo "❌ SMS code NOT found in VehicleRequestController\n";
}

// Try to send SMS manually to test
if ($latestTrip && $latestTrip->driver && $latestTrip->driver->phone) {
    echo "\n=== Testing SMS Manually ===\n";
    echo "Attempting to send SMS to driver: {$latestTrip->driver->name} ({$latestTrip->driver->phone})\n\n";
    
    try {
        $smsService = new App\Services\SmsService();
        $result = $smsService->sendTripAssignmentNotification($latestTrip->driver, $latestTrip);
        echo "✅ SMS sent successfully!\n";
        echo "Response: " . json_encode($result) . "\n";
    } catch (Exception $e) {
        echo "❌ SMS failed: " . $e->getMessage() . "\n";
    }
}
