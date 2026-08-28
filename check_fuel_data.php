<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$requests = App\Models\FuelRequest::latest()->take(5)->get();
echo "LAST 5 FUEL REQUESTS:\n";
foreach($requests as $r) {
    echo "- ID: {$r->id}, Status: {$r->status}, Actor ID: " . ($r->fuel_actor_employee_id ?? 'NULL') . "\n";
}
