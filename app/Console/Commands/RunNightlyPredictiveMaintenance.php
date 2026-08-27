<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunNightlyPredictiveMaintenance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:run-nightly-predictive-maintenance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Runs AI fleet health analysis to predict maintenance needs.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting Nightly AI Predictive Maintenance...");
        (new \App\Services\SmartProcessing\MaintenancePredictorService())->runNightlyAnalysis();
        $this->info("Analysis completed successfully.");
    }
}
