<?php

namespace App\Console\Commands;

use App\Services\BureauInactivityService;
use Illuminate\Console\Command;

class CheckBureauInactivity extends Command
{
    protected $signature = 'app:check-bureau-inactivity';
    protected $description = 'Detect bureaus inactive for 3+ weeks and send automatic alerts';

    public function handle(): int
    {
        BureauInactivityService::syncAndCheck(true);
        $this->info('Bureau inactivity check completed.');
        return Command::SUCCESS;
    }
}

