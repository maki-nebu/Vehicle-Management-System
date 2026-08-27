<?php
namespace App\Services\SmartProcessing;

use App\Models\Car;
use App\Models\SettingSup;

class MaintenancePredictorService
{
    /**
     * Run nightly health check for the entire fleet.
     */
    public function runNightlyAnalysis()
    {
        $cars = Car::where('is_active', true)->get();
        $engine = new SmartFleetEngine();
        $settings = SettingSup::first();

        foreach ($cars as $car) {
            // Update mileage-based health
            $engine->updateVehicleHealth($car);
            
            // Check for Service Requirement
            $this->checkForServiceNeed($car, $settings);
        }
    }

    /**
     * More advanced logic for service prediction.
     */
    private function checkForServiceNeed(Car $car, $settings)
    {
        $serviceInterval = 5000; // Standard 5000km interval
        $kmSinceLastService = $car->mileage - $car->last_major_service_km;

        if ($kmSinceLastService >= $serviceInterval) {
            $car->health_score = max(0, $car->health_score - 20);
            $car->ai_status = 'warning';
            $car->save();
            
            // Log for manual review or send alert (Simulated)
            \Log::info("AI Maintenance Alert: Car {$car->plate_number} is overdue for service by {$kmSinceLastService}km.");
        }
    }
}
