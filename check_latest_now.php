<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      Latest Assignment Check - RIGHT NOW                 ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Get the most recent updated request
$latestRequest = App\Models\VehicleRequest::with(['driver', 'employee', 'departmentHead', 'vehicle'])
    ->orderBy('updated_at', 'desc')
    ->first();

if ($latestRequest) {
    echo "LATEST REQUEST:\n";
    echo "  Request ID: {$latestRequest->id}\n";
    echo "  Updated At: {$latestRequest->updated_at}\n";
    echo "  Status: {$latestRequest->status}\n";
    echo "  Trip Status: {$latestRequest->trip_status}\n\n";
    
    echo "VEHICLE:\n";
    if ($latestRequest->vehicle) {
        echo "  Name: {$latestRequest->vehicle->name}\n";
        echo "  Plate: {$latestRequest->vehicle->plate_number}\n";
    } else {
        echo "  ❌ No vehicle assigned\n";
    }
    echo "\n";
    
    echo "DRIVER:\n";
    if ($latestRequest->driver) {
        echo "  ID: {$latestRequest->driver->id}\n";
        echo "  Name: {$latestRequest->driver->name}\n";
        echo "  Phone: " . ($latestRequest->driver->phone ?: "❌ NO PHONE") . "\n";
        
        if (!empty($latestRequest->driver->phone)) {
            echo "  SMS Status: ✅ CAN SEND\n";
        } else {
            echo "  SMS Status: ❌ CANNOT SEND - NO PHONE\n";
        }
    } else {
        echo "  ❌ No driver assigned\n";
    }
    echo "\n";
    
    echo "REQUESTER:\n";
    if ($latestRequest->employee) {
        echo "  Type: Employee\n";
        echo "  Name: {$latestRequest->employee->name}\n";
        echo "  Phone: " . ($latestRequest->employee->phone ?? "N/A") . "\n";
    } elseif ($latestRequest->departmentHead) {
        echo "  Type: Department Head\n";
        echo "  Name: {$latestRequest->departmentHead->name}\n";
        $phone = $latestRequest->departmentHead->phone_numbers ?? $latestRequest->departmentHead->phone ?? null;
        if (is_array($phone)) {
            $phone = implode(', ', $phone);
        }
        echo "  Phone: " . ($phone ?? "N/A") . "\n";
    } else {
        echo "  ❌ No requester found\n";
    }
    echo "\n";
    
    echo "TRIP DETAILS:\n";
    echo "  From: " . ($latestRequest->start_location ?? "N/A") . "\n";
    echo "  To: " . ($latestRequest->end_location ?? $latestRequest->destination ?? "N/A") . "\n";
    echo "  Purpose: " . ($latestRequest->purpose ?? "N/A") . "\n";
    
} else {
    echo "❌ No requests found\n";
}

echo "\n╔══════════════════════════════════════════════════════════╗\n";
echo "║      CHECKING LOGS FOR SMS ACTIVITY                      ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Check latest log entries
$logFile = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $smsLines = array_filter($lines, function($line) {
        return stripos($line, 'SMS') !== false || stripos($line, 'Driver has no phone') !== false;
    });
    
    $recentSms = array_slice($smsLines, -5);
    
    if (!empty($recentSms)) {
        echo "RECENT SMS LOGS (Last 5):\n";
        foreach ($recentSms as $line) {
            echo $line;
        }
    } else {
        echo "❌ No SMS logs found\n";
    }
} else {
    echo "❌ Log file not found\n";
}

echo "\n";
