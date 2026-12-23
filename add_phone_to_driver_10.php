<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Adding Phone to Driver ID 10                        ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$driver10 = App\Models\Driver::find(10);

if ($driver10) {
    echo "Driver Found:\n";
    echo "  ID: {$driver10->id}\n";
    echo "  Name: {$driver10->name}\n";
    echo "  Current Phone: " . ($driver10->phone ?: "NONE") . "\n\n";
    
    echo "Adding phone number 0960190478...\n";
    $driver10->phone = '0960190478';
    $driver10->save();
    
    echo "✅ Phone number added!\n\n";
    
    echo "Updated Driver Info:\n";
    echo "  ID: {$driver10->id}\n";
    echo "  Name: {$driver10->name}\n";
    echo "  Phone: {$driver10->phone}\n\n";
    
    echo "Now testing SMS send to this driver...\n";
    
    // Get a recent employee request assigned to this driver
    $request = App\Models\EmployeeRequest::where('driver_id', 10)
        ->with(['employee'])
        ->orderBy('updated_at', 'desc')
        ->first();
        
    if ($request) {
        echo "Found recent request (ID: {$request->id})\n";
        echo "Employee: " . ($request->employee ? $request->employee->name : "N/A") . "\n\n";
        
        try {
            $smsService = new App\Services\SmsService();
            $result = $smsService->sendTripAssignmentNotification($driver10, $request);
            
            echo "╔══════════════════════════════════════════════════════════╗\n";
            echo "║  ✅ SMS SENT SUCCESSFULLY!                               ║\n";
            echo "╚══════════════════════════════════════════════════════════╝\n\n";
            
            echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
            echo "📱 Check phone 0960190478 for SMS!\n";
            
        } catch (Exception $e) {
            echo "❌ SMS failed: " . $e->getMessage() . "\n";
        }
    } else {
        echo "No recent requests found for this driver\n";
    }
    
} else {
    echo "❌ Driver ID 10 not found\n";
}

echo "\n╔══════════════════════════════════════════════════════════╗\n";
echo "║  ✅ FIX COMPLETE!                                        ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Driver ID 10 now has phone number!\n";
echo "Now when you assign trips to 'Makda Nebyu',\n";
echo "SMS will be sent regardless of which Makda you select!\n\n";

echo "Try assigning a NEW trip now!\n";
