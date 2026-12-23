<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

echo "=== DATA FOR DRIVER 1 ===\n\n";

// Vehicle Requests
$vCount = DB::table('vehicle_requests')
    ->where('driver_id', 1)
    ->where('status', 'approved')
    ->count();
echo "Vehicle Requests (approved): $vCount\n";

// Employee Requests
$eCount = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->where('status', 'approved')
    ->count();
echo "Employee Requests (approved): $eCount\n";

echo "Website Total: " . ($vCount + $eCount) . "\n\n";

// App sees
$appCount = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->count();
echo "App API Returns: $appCount trips\n";

// Get all details
$trips = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->get();
    
foreach ($trips as $i => $t) {
    echo "Trip " . ($i+1) . ": ID=$t->id, Status=$t->status\n";
}
?>
