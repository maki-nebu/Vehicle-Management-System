<?php

namespace App\Services\SmartProcessing;

use App\Models\Car;
use App\Models\FuelRequest;
use Carbon\Carbon;

class SmartFleetEngine
{
    protected $settings;

    public function __construct()
    {
        $this->settings = \App\Models\SettingSup::first();
    }

    /**
     * Analyze a fuel request for anomalies.
     * This is the "Fuel Anomaly AI" logic.
     */
    public function analyzeFuelRequest(FuelRequest $fuelRequest)
    {
        $car = $fuelRequest->car;
        if (!$car) return;

        // 1. Calculate the consumption rate for this specific request
        // Previous Mileage vs Current Mileage
        $lastRequest = FuelRequest::where('car_id', $car->id)
            ->where('id', '<', $fuelRequest->id)
            ->whereNotNull('current_mileage')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastRequest && $fuelRequest->current_mileage > $lastRequest->current_mileage) {
            $distanceTraveled = $fuelRequest->current_mileage - $lastRequest->current_mileage;
            $litersUsed = $fuelRequest->liters_given ?? $fuelRequest->liters_requested;
            
            if ($litersUsed > 0) {
                $consumptionRate = $distanceTraveled / $litersUsed;
                $fuelRequest->consumption_rate = $consumptionRate;

                // 2. Compare against baseline
                $baseline = $car->fuel_efficiency_baseline ?? $car->fuel_consumption; // Use fixed consumption if baseline not yet calculated
                
                if ($baseline > 0 && ($this->settings->ai_enabled ?? true)) {
                    // Use dynamic threshold from Super Admin
                    $percentage = ($this->settings->ai_fuel_anomaly_threshold ?? 30) / 100;
                    $threshold = $baseline * (1 - $percentage); 
                    
                    if ($consumptionRate < $threshold) {
                        $fuelRequest->is_anomaly = true;
                        $fuelRequest->anomaly_details = "Consumption ($consumptionRate KM/L) is significantly lower than baseline ($baseline KM/L). Possible fuel leak or theft.";
                        
                        // Drop car health score slightly
                        $car->health_score = max(0, $car->health_score - 5);
                        $car->ai_status = 'warning';
                        $car->save();
                    } else {
                        $fuelRequest->is_anomaly = false;
                        $fuelRequest->anomaly_details = null;
                        
                        // If it's consistent, improve health score slightly
                        $car->health_score = min(100, $car->health_score + 1);
                        if ($car->health_score > 80) $car->ai_status = 'optimal';
                        $car->save();
                    }
                }
            }
        }

        $fuelRequest->save();
    }

    /**
     * Calculate and update the "Fuel Baseline" for a car based on history.
     */
    public function updateCarFuelBaseline(Car $car)
    {
        $recentRequests = FuelRequest::where('car_id', $car->id)
            ->where('is_anomaly', false) // Don't use theft/leaks to calculate baseline
            ->whereNotNull('consumption_rate')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        if ($recentRequests->count() >= 3) {
            $averageRate = $recentRequests->avg('consumption_rate');
            $car->fuel_efficiency_baseline = $averageRate;
            $car->save();
        }
    }

    /**
     * Predict health status based on age and complaints.
     */
    public function updateVehicleHealth(Car $car)
    {
        // Simple logic: Health drops based on mileage and pending complaints
        $mileageFactor = floor($car->mileage / 10000); // 1 point per 10k km
        $complaintCount = \App\Models\Complaint::where('car_id', $car->id)->where('status', 'pending')->count();
        
        $newScore = 100 - ($mileageFactor + ($complaintCount * 10));
        $car->health_score = max(0, $newScore);
        
        if ($car->health_score < ($this->settings->ai_health_critical_threshold ?? 40)) {
            $car->ai_status = 'critical';
        } elseif ($car->health_score < ($this->settings->ai_health_warning_threshold ?? 75)) {
            $car->ai_status = 'warning';
        } else {
            $car->ai_status = 'optimal';
        }
        
        $car->save();
    }

    /**
     * Sync driver and car availability based on active trips.
     */
    public function syncAvailability($companyName = null)
    {
        // 1. Reset everyone to Available
        $driverQuery = \App\Models\Driver::query();
        $carQuery = \App\Models\Car::query();

        if ($companyName) {
            $driverQuery->where('company_name', $companyName);
            $carQuery->where('company_name', $companyName);
        }

        $driverQuery->update(['available' => 1]);
        $carQuery->update(['is_available' => 1]);

        // 2. Identify Busy IDs (Assigned to Approved trips that aren't finished)
        // Vehicle Requests
        $busyVR = \App\Models\VehicleRequest::where('status', 'approved')
            ->whereNull('trip_end_time');
        
        if ($companyName) {
            $busyVR->whereHas('departmentHead', function($q) use ($companyName) {
                $q->where('company_name', $companyName);
            });
        }
        $busyVRData = $busyVR->get(['driver_id', 'vehicle_id']);

        // Employee Requests
        $busyER = \App\Models\EmployeeRequest::where('status', 'approved')
            ->whereNull('trip_end_time');
        
        if ($companyName) {
            $busyER->whereHas('employee', function($q) use ($companyName) {
                $q->where('company_name', $companyName);
            });
        }
        $busyERData = $busyER->get(['driver_id', 'vehicle_id']);

        // 3. Extract and filter Busy IDs
        $busyDriverIds = $busyVRData->pluck('driver_id')
            ->concat($busyERData->pluck('driver_id'))
            ->filter()
            ->unique();

        $busyCarIds = $busyVRData->pluck('vehicle_id')
            ->concat($busyERData->pluck('vehicle_id'))
            ->filter()
            ->unique();

        // 4. Mark as Busy
        if ($busyDriverIds->isNotEmpty()) {
            \App\Models\Driver::whereIn('id', $busyDriverIds)->update(['available' => 0]);
        }
        if ($busyCarIds->isNotEmpty()) {
            \App\Models\Car::whereIn('id', $busyCarIds)->update(['is_available' => 0]);
        }
    }

    /**
     * AI Complaint Triage: Categorize and prioritize complaints based on text.
     */
    public function triageComplaint(\App\Models\Complaint $complaint)
    {
        if (!($this->settings->ai_enabled ?? true)) return;

        $text = strtolower($complaint->subject . ' ' . $complaint->message);
        
        // 1. Keyword-based Smart Categorization (Simulation for NLP if no API key)
        $categories = [
            'Mechanical' => ['engine', 'transmission', 'brake', 'noise', 'gear', 'steering', 'wheel'],
            'Electrical' => ['battery', 'light', 'alternator', 'starter', 'fuse', 'sensor', 'wiring'],
            'Safety' => ['brake', 'tire', 'seatbelt', 'mirror', 'steering', 'leak', 'fire', 'smoke'],
            'AC/Comfort' => ['ac', 'cooling', 'heater', 'smell', 'noise', 'dirty', 'seat'],
            'Administrative' => ['license', 'paper', 'insurance', 'fuel', 'card', 'key'],
        ];

        $matchedCategory = 'Other';
        foreach ($categories as $cat => $keywords) {
            foreach ($keywords as $word) {
                if (str_contains($text, $word)) {
                    $matchedCategory = $cat;
                    break 2;
                }
            }
        }

        // 2. Risk Scoring (Simulation)
        $riskScore = 2; // Default
        $urgentKeywords = ['brake', 'smoke', 'fire', 'leak', 'accident', 'fail', 'dangerous', 'broken'];
        foreach ($urgentKeywords as $word) {
            if (str_contains($text, $word)) {
                $riskScore = 9;
                $complaint->priority = 'high';
                break;
            }
        }

        // 3. Sentiment Analysis
        $negativeKeywords = ['bad', 'worst', 'emergency', 'help', 'stuck', 'terrible', 'angry'];
        $sentiment = 'Neutral';
        foreach ($negativeKeywords as $word) {
            if (str_contains($text, $word)) {
                $sentiment = 'Negative';
                break;
            }
        }

        // 4. Suggested Action
        $action = "Wait for Manager Review.";
        if ($matchedCategory === 'Mechanical' || $riskScore > 7) {
            $action = "🚩 URGENT: Schedule Inspection at Garage immediately.";
        } elseif ($matchedCategory === 'Electrical') {
            $action = "Check battery and alternator performance.";
        } elseif ($matchedCategory === 'Administrative') {
            $action = "Verify documents in vehicle logbook.";
        }

        // Update Complaint
        $complaint->ai_category = $matchedCategory;
        $complaint->ai_risk_score = $riskScore;
        $complaint->ai_sentiment = $sentiment;
        $complaint->ai_suggested_action = $action;
        $complaint->ai_triaged = true;
        $complaint->save();
    }
}
