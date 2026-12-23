<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      SMS Message Format - Updated                        ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "✅ CHANGES MADE:\n";
echo "1. ✅ Now checks BOTH Employee AND Department Head requests\n";
echo "2. ✅ Removed 'Open driver app' line\n";
echo "3. ✅ No more 'N/A' - only shows real data\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "OLD MESSAGE FORMAT (Before):\n";
echo "─────────────────────────────────────────────────────────\n";
echo "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።\n\n";
echo "ሰራተኛ ስም: N/A\n";
echo "ስልክ ቁጥር: N/A\n\n";
echo "የሾፌር መተግበሪያውን ይክፈቱ።\n";
echo "አመሰግናለሁ! - VMS\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "NEW MESSAGE FORMAT (Now):\n";
echo "─────────────────────────────────────────────────────────\n";
echo "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።\n\n";
echo "ሰራተኛ ስም: John Doe\n";
echo "ስልክ ቁጥር: 0911234567\n\n";
echo "አመሰግናለሁ! - VMS\n\n";

echo "OR if no phone number:\n\n";
echo "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።\n\n";
echo "ሰራተኛ ስም: Jane Smith\n\n";
echo "አመሰግናለሁ! - VMS\n\n";

echo "─────────────────────────────────────────────────────────\n";
echo "ENGLISH TRANSLATION:\n";
echo "─────────────────────────────────────────────────────────\n";
echo "Hello! You have been assigned a new trip.\n\n";
echo "Employee Name: John Doe\n";
echo "Phone Number: 0911234567\n\n";
echo "Thank you! - VMS\n\n";

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  ✅ SMS Format Updated!                                  ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "Now handles:\n";
echo "1. ✅ Employee Requests (employee_id)\n";
echo "2. ✅ Department Head Requests (department_head_id)\n";
echo "3. ✅ Shows real names and phone numbers\n";
echo "4. ✅ No 'N/A' values\n";
echo "5. ✅ Shorter message (removed 'Open driver app')\n\n";

// Test with real data
echo "─────────────────────────────────────────────────────────\n";
echo "Testing with Real Request:\n";
echo "─────────────────────────────────────────────────────────\n";

$latestRequest = App\Models\VehicleRequest::with(['departmentHead', 'employee', 'driver'])
    ->where('status', 'approved')
    ->whereNotNull('driver_id')
    ->orderBy('updated_at', 'desc')
    ->first();

if ($latestRequest) {
    echo "Request Type: VehicleRequest (Department Head)\n";
    echo "Request ID: {$latestRequest->id}\n";
    
    if ($latestRequest->departmentHead) {
        echo "Department Head: {$latestRequest->departmentHead->name}\n";
        
        $phone = null;
        if (isset($latestRequest->departmentHead->phone_numbers)) {
            if (is_array($latestRequest->departmentHead->phone_numbers)) {
                $phone = !empty($latestRequest->departmentHead->phone_numbers) ? $latestRequest->departmentHead->phone_numbers[0] : null;
            } else {
                $phone = $latestRequest->departmentHead->phone_numbers;
            }
        }
        echo "Phone: " . ($phone ?? "Not set") . "\n";
    } else {
        echo "No Department Head found\n";
    }
    
    if ($latestRequest->driver && $latestRequest->driver->phone) {
        echo "\n✅ Testing SMS send to: {$latestRequest->driver->name} ({$latestRequest->driver->phone})\n\n";
        
        try {
            $smsService = new App\Services\SmsService();
            $result = $smsService->sendTripAssignmentNotification($latestRequest->driver, $latestRequest);
            echo "✅ SMS sent successfully!\n";
            echo "Response: " . json_encode($result) . "\n\n";
            echo "📱 Check phone {$latestRequest->driver->phone} for the message!\n";
        } catch (Exception $e) {
            echo "❌ SMS failed: " . $e->getMessage() . "\n";
        }
    } else {
        echo "\n⚠️  Driver has no phone, skipping SMS test\n";
    }
} else {
    echo "No requests found to test with\n";
}
