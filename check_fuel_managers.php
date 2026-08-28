<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = App\Models\Employee::where('is_fuel_manager', true)->count();
echo "Total Fuel Managers: $count\n";

$managers = App\Models\Employee::where('is_fuel_manager', true)->get();
foreach($managers as $m) {
    echo "- ID: {$m->id}, Name: {$m->name}, Company: {$m->company_name}\n";
}
