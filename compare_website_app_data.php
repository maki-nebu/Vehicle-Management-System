<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

echo "=== COMPARING WEBSITE VS APP DATA FOR DRIVER 1 ===\n\n";

// ===== WEBSITE DATA =====
echo "WEBSITE SEES:\n";

$vRequests = DB::table('vehicle_requests')
    ->where('driver_id', 1)
    ->where('status', 'approved')
    ->get();
    
echo "Vehicle Requests (approved): " . count($vRequests) . "\n";

$eRequests = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->where('status', 'approved')
    ->get();
    
echo "Employee Requests (approved): " . count($eRequests) . "\n";
echo "Website Total: " . (count($vRequests) + count($eRequests)) . " items\n\n";

// ===== APP DATA =====
echo "APP SEES:\n";

$appRequests = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->orderBy('start_at', 'desc')
    ->get();
    
echo "Employee Requests (ALL): " . count($appRequests) . " items\n";

echo "\n=== DETAIL ===\n";
foreach ($appRequests as $i => $req) {
    echo "Request #" . ($i+1) . ": ID=$req->id, Status=$req->status, Purpose=$req->purpose\n";
}
?>
