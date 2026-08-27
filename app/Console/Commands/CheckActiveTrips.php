<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VehicleRequest;

class CheckActiveTrips extends Command
{
    protected $signature = 'trips:check-active';
    protected $description = 'Check active trips in database';

    public function handle()
    {
        $this->info('=== ALL TRIPS IN DATABASE ===');
        $trips = VehicleRequest::with(['driver', 'vehicle'])
            ->where('status', 'approved')
            ->get(['id', 'driver_id', 'vehicle_id', 'status', 'trip_status', 'trip_start_time', 'trip_end_time']);
        
        foreach ($trips as $trip) {
            $this->line(sprintf(
                'ID: %d | Driver: %s | Vehicle: %s | Status: %s | Trip Status: %s | Started: %s | Ended: %s',
                $trip->id,
                $trip->driver->name ?? 'NULL',
                $trip->vehicle->plate_number ?? 'NULL',
                $trip->status ?? 'NULL',
                $trip->trip_status ?? 'NULL',
                $trip->trip_start_time ?? 'NULL',
                $trip->trip_end_time ?? 'NULL'
            ));
        }
        
        $this->info('');
        $this->info('=== TRIPS MATCHING ACTIVE QUERY ===');
        $activeTrips = VehicleRequest::with(['driver', 'vehicle'])
            ->where('status', 'approved')
            ->where('trip_status', 'started')
            ->get();
            
        $this->line('Found: ' . $activeTrips->count() . ' active trips');
        
        foreach ($activeTrips as $trip) {
            $this->line('  - Trip #' . $trip->id . ': ' . ($trip->driver->name ?? 'No Driver') . ' in ' . ($trip->vehicle->plate_number ?? 'No Vehicle'));
        }
        
        return 0;
    }
}
