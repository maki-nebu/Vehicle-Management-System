<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;
use App\Models\Admin;

class CheckDriverAvailability extends Command
{
    protected $signature = 'drivers:check';
    protected $description = 'Check driver availability and company names';

    public function handle()
    {
        $this->info('=== DRIVERS IN DATABASE ===');
        $drivers = Driver::all(['id', 'name', 'available', 'company_name']);
        
        foreach ($drivers as $driver) {
            $this->line(sprintf(
                'ID: %d | Name: %s | Available: %s | Company: %s',
                $driver->id,
                $driver->name,
                $driver->available ? 'YES' : 'NO',
                $driver->company_name ?? 'NULL'
            ));
        }
        
        $this->info('');
        $this->info('=== ADMINS IN DATABASE ===');
        $admins = Admin::all(['id', 'name', 'company_name']);
        
        foreach ($admins as $admin) {
            $this->line(sprintf(
                'ID: %d | Name: %s | Company: %s',
                $admin->id,
                $admin->name,
                $admin->company_name ?? 'NULL'
            ));
        }
        
        $this->info('');
        $this->info('=== AVAILABLE DRIVERS QUERY TEST ===');
        $availableDrivers = Driver::where('available', 1)->get(['id', 'name', 'company_name']);
        $this->line('Found ' . $availableDrivers->count() . ' available drivers');
        
        foreach ($availableDrivers as $driver) {
            $this->line('  - ' . $driver->name . ' (' . ($driver->company_name ?? 'NULL') . ')');
        }
        
        return 0;
    }
}
