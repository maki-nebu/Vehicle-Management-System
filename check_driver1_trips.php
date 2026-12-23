<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

echo "=== CHECKING DRIVER 1 TRIPS ===\n";

$trips = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->orderBy('start_at', 'desc')
    ->get();

echo "Total trips for Driver 1: " . count($trips) . "\n\n";

foreach ($trips as $i => $trip) {
    echo "Trip #" . ($i+1) . ": ID=$trip->id, Status=$trip->trip_status, Location: $trip->start_location → $trip->end_location\n";
}

echo "\n=== CHECK DUPLICATES ===\n";
$ids = DB::table('employee_requests')
    ->where('driver_id', 1)
    ->pluck('id')
    ->toArray();

$uniqueIds = array_unique($ids);
echo "Total IDs: " . count($ids) . "\n";
echo "Unique IDs: " . count($uniqueIds) . "\n";

if (count($ids) !== count($uniqueIds)) {
    echo "⚠️ DUPLICATES FOUND!\n";
    $duplicates = array_count_values($ids);
    foreach ($duplicates as $id => $count) {
        if ($count > 1) {
            echo "Trip ID $id appears $count times\n";
        }
    }
}
?>
