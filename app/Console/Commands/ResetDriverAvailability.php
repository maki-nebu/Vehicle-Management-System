<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;
use App\Models\VehicleRequest;

class ResetDriverAvailability extends Command
{
    protected $signature = 'drivers:reset-availability';
    protected $description = 'Reset driver availability based on active trips';

    public function handle()
    {
        // Get all drivers who are currently on active trips
        $activeDriverIds = VehicleRequest::whereIn('trip_status', ['started', 'active'])
            ->pluck('driver_id')
            ->unique()
            ->toArray();

        // Set all drivers without active trips as available
        Driver::whereNotIn('id', $activeDriverIds)->update(['available' => true]);
        
        // Set drivers with active trips as unavailable
        Driver::whereIn('id', $activeDriverIds)->update(['available' => false]);

        $this->info('Driver availability has been reset successfully!');
        $this->info('Available drivers: ' . Driver::where('available', true)->count());
        $this->info('Busy drivers: ' . Driver::where('available', false)->count());
        
        return 0;
    }
}
