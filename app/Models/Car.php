<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'plate_number',
        'plate_country',
        'plate_code',
        'type',
        'capacity',
        'fuel_capacity',
        'fuel_consumption',
        'fuel_type',
        'mileage',
        'is_active',
        'is_available',
        'required_category',
        'required_stage',
        'maintenance_status',
        'image',
        'notes',
        'company_name',
        'health_score',
        'fuel_efficiency_baseline',
        'ai_status',
        'last_major_service_km',
    ];
    public function driver()
    {
        return $this->hasOne(\App\Models\Driver::class, 'assigned_car_id');
    }
}

