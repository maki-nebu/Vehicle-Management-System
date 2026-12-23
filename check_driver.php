<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$d = App\Models\Driver::where('email', 'joni@gmail.com')->first();
echo 'Driver ID: ' . $d->id . PHP_EOL;

$vr = App\Models\VehicleRequest::where('driver_id', $d->id)->get(['id', 'status', 'trip_status']);
echo 'VehicleRequests: ' . json_encode($vr) . PHP_EOL;

$er = App\Models\EmployeeRequest::where('driver_id', $d->id)->get(['id', 'status', 'trip_status']);
echo 'EmployeeRequests: ' . json_encode($er) . PHP_EOL;
