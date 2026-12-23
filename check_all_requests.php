<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║      ALL Recent Requests Check                           ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "──────────────────────────────────────────────────────────\n";
echo "1. VEHICLE REQUESTS (Department Head):\n";
echo "──────────────────────────────────────────────────────────\n";

$vehicleRequests = App\Models\VehicleRequest::with(['driver', 'departmentHead', 'vehicle'])
    ->orderBy('updated_at', 'desc')
    ->limit(5)
    ->get();

foreach ($vehicleRequests as $req) {
    echo "ID {$req->id}: Updated {$req->updated_at}\n";
    echo "  Status: {$req->status} / {$req->trip_status}\n";
    echo "  Driver: " . ($req->driver ? "{$req->driver->name} (ID: {$req->driver->id}, Phone: " . ($req->driver->phone ?: "NONE") . ")" : "Not assigned") . "\n";
    echo "  Vehicle: " . ($req->vehicle ? "{$req->vehicle->name} - {$req->vehicle->plate_number}" : "Not assigned") . "\n";
    echo "  Dept Head: " . ($req->departmentHead ? $req->departmentHead->name : "N/A") . "\n";
    echo "\n";
}

echo "──────────────────────────────────────────────────────────\n";
echo "2. EMPLOYEE REQUESTS:\n";
echo "──────────────────────────────────────────────────────────\n";

$employeeRequests = App\Models\EmployeeRequest::with(['driver', 'employee', 'vehicle'])
    ->orderBy('updated_at', 'desc')
    ->limit(5)
    ->get();

if ($employeeRequests->count() > 0) {
    foreach ($employeeRequests as $req) {
        echo "ID {$req->id}: Updated {$req->updated_at}\n";
        echo "  Status: {$req->status}\n";
        echo "  Driver: " . ($req->driver ? "{$req->driver->name} (ID: {$req->driver->id}, Phone: " . ($req->driver->phone ?: "NONE") . ")" : "Not assigned") . "\n";
        echo "  Vehicle: " . ($req->vehicle ? "{$req->vehicle->name} - {$req->vehicle->plate_number}" : "Not assigned") . "\n";
        echo "  Employee: " . ($req->employee ? $req->employee->name : "N/A") . "\n";
        echo "  From: " . ($req->start_location ?? "N/A") . " To: " . ($req->end_location ?? $req->destination ?? "N/A") . "\n";
        echo "\n";
    }
} else {
    echo "No employee requests found\n\n";
}

echo "──────────────────────────────────────────────────────────\n";
echo "3. CHECKING IF 'Selam AA98454' EXISTS:\n";
echo "──────────────────────────────────────────────────────────\n";

// Check for the vehicle from your screenshot
$vehicle = App\Models\Car::where('plate_number', 'LIKE', '%AA98454%')
    ->orWhere('name', 'LIKE', '%Selam%')
    ->first();

if ($vehicle) {
    echo "✅ Found vehicle:\n";
    echo "  ID: {$vehicle->id}\n";
    echo "  Name: {$vehicle->name}\n";
    echo "  Plate: {$vehicle->plate_number}\n";
    
    // Find recent assignments to this vehicle
    $recentWithThisVehicle = App\Models\VehicleRequest::where('vehicle_id', $vehicle->id)
        ->orWhereHas('vehicle', function($q) use ($vehicle) {
            $q->where('id', $vehicle->id);
        })
        ->with(['driver'])
        ->orderBy('updated_at', 'desc')
        ->limit(3)
        ->get();
        
    if ($recentWithThisVehicle->count() > 0) {
        echo "\n  Recent assignments to this vehicle:\n";
        foreach ($recentWithThisVehicle as $r) {
            echo "    - Request #{$r->id}: Driver " . ($r->driver ? $r->driver->name : "None") . " ({$r->updated_at})\n";
        }
    }
} else {
    echo "❌ Vehicle 'Selam AA98454' not found\n";
    echo "Searching for similar...\n";
    
    $similarVehicles = App\Models\Car::where('plate_number', 'LIKE', '%AA%')
        ->orWhere('name', 'LIKE', '%Selam%')
        ->limit(5)
        ->get();
        
    if ($similarVehicles->count() > 0) {
        echo "\nSimilar vehicles found:\n";
        foreach ($similarVehicles as $v) {
            echo "  - {$v->name} ({$v->plate_number})\n";
        }
    }
}

echo "\n──────────────────────────────────────────────────────────\n";
echo "4. LATEST LOG ENTRIES (Last 10 SMS-related):\n";
echo "──────────────────────────────────────────────────────────\n";

$logFile = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    exec('tail -n 100 "' . $logFile . '" | grep -i "sms\|phone" | tail -10', $output);
    if (!empty($output)) {
        foreach ($output as $line) {
            echo $line . "\n";
        }
    } else {
        echo "No recent SMS logs\n";
    }
}

echo "\n";
