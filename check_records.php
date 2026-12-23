<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$locs = App\Models\DriverLocation::all()->toArray();
$trips = App\Models\EmployeeRequest::where('trip_status', 'started')->get()->toArray();
var_dump(count($locs));
var_dump(count($trips));
