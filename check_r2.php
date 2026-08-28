<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$r = App\Models\FuelRequest::find(2);
if ($r) {
    echo "ID: " . $r->id . "\n";
    echo "Status: " . $r->status . "\n";
    echo "Fuel Actor Employee ID: " . ($r->fuel_actor_employee_id ?? 'NULL') . "\n";
    echo "Fuel Actor ID: " . ($r->fuel_actor_id ?? 'NULL') . "\n";
    echo "Employee ID: " . ($r->employee_id ?? 'NULL') . "\n";
} else {
    echo "Not found.\n";
}
