<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Reassign Trip #12 to Makda (with SMS)              ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get Trip 12 and Makda Nebyu
$trip = App\Models\VehicleRequest::find(12);
$makda = App\Models\Driver::find(5); // Makda Nebyu with phone

if (!$trip) {
    echo "❌ Trip #12 not found\n";
    exit;
}

if (!$makda) {
    echo "❌ Makda Nebyu not found\n";
    exit;
}

echo "Current Trip Info:\n";
echo "  Trip ID: {$trip->id}\n";
echo "  Current Driver: " . ($trip->driver ? $trip->driver->name : "None") . "\n\n";

echo "Reassigning to Makda Nebyu...\n";

// Update the trip to assign Makda
$trip->driver_id = $makda->id;
$trip->save();

echo "✅ Trip reassigned to Makda Nebyu\n\n";

// Now send SMS
echo "Sending SMS notification...\n";

try {
    $smsService = new App\Services\SmsService();
    $result = $smsService->sendTripAssignmentNotification($makda, $trip);
    
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n\n";
    
    echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    echo "📱 Check phone 0960190478 for the SMS!\n\n";
    
    echo "SMS Message sent (in Amharic):\n";
    echo "  'Hello! You have been assigned a new trip.\n";
    echo "   Employee Name: [name]\n";
    echo "   Phone Number: [phone]\n";
    echo "   Please open the driver app.\n";
    echo "   Thank you! - VMS'\n";
    
} catch (Exception $e) {
    echo "❌ SMS failed: " . $e->getMessage() . "\n";
}
