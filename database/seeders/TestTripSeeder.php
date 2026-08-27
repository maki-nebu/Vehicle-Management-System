<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;
use App\Models\Car;
use App\Models\DepartmentHead;
use App\Models\VehicleRequest;

class TestTripSeeder extends Seeder
{
    public function run()
    {
        $d = Driver::first();
        $v = Car::first();
        $dh = DepartmentHead::first();

        if($d && $v && $dh) {
            // 1. Assigned Trip (Not Started) - SHOULD NO LONGER SHOW IN LIVE ACTIVITY
            VehicleRequest::create([
                'department_head_id' => $dh->id,
                'driver_id' => $d->id,
                'vehicle_id' => $v->id,
                'start_location' => 'Head Office',
                'end_location' => 'City Hall',
                'purpose' => 'Meeting with Mayor',
                'start_at' => now(),
                'end_at' => now()->addDay(),
                'status' => 'approved',
                'admin_status' => 'approved',
                'trip_status' => null, 
                'trip_start_time' => null
            ]);
            $this->command->info('Created Assigned Trip');

            // 2. Started Trip - SHOULD SHOW IN LIVE ACTIVITY
            $v2 = Car::where('id', '!=', $v->id)->first();
            if($v2) {
                VehicleRequest::create([
                    'department_head_id' => $dh->id,
                    'driver_id' => $d->id,
                    'vehicle_id' => $v2->id,
                    'start_location' => 'Branch Office',
                    'end_location' => 'Warehouse',
                    'purpose' => 'Inspection',
                    'start_at' => now(),
                    'end_at' => now()->addDay(),
                    'status' => 'approved',
                    'admin_status' => 'approved',
                    'trip_status' => 'started',
                    'trip_start_time' => now(),
                    'initial_fuel' => 50.0
                ]);
                $this->command->info('Created Started Trip');
            }
        } else {
            $this->command->error('Missing Driver, Car or DeptHead');
        }
    }
}
