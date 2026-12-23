<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$vr = App\Models\VehicleRequest::where('driver_id', 1)->get()->toArray();
$er = App\Models\EmployeeRequest::where('driver_id', 1)->get()->toArray();
echo json_encode(['vr' => $vr, 'er' => $er]);
