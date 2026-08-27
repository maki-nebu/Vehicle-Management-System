<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Driver extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'company_name',
        'name',
        'email',
        'password',
        'gender',
        'phone',
        'phone_numbers',
        'license_number',
        'license_category',
        'license_stage',
        'available',
        'profile_photo',
        'security_question',
        'security_answer',
        'assigned_car_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_numbers' => 'array',
        'available' => 'boolean',
    ];

    public function vehicleRequests()
    {
        return $this->hasMany(\App\Models\VehicleRequest::class);
    }

    public function fuelRequests()
    {
        return $this->hasMany(\App\Models\FuelRequest::class);
    }

    public function assignedCar()
    {
        return $this->belongsTo(\App\Models\Car::class, 'assigned_car_id');
    }

    /**
     * Check if the driver is legally compatible to drive a specific car.
     * @param \App\Models\Car $car
     * @return bool
     */
    public function canDrive($car)
    {
        // 1. Stage Rule: Higher stage can drive lower stage
        if ($this->license_stage < $car->required_stage) {
            return false;
        }

        // 2. Category Rule:
        // Cargo driver can drive both Cargo and Public vehicles.
        // Public driver can ONLY drive Public vehicles.
        if ($car->required_category === 'cargo') {
            return $this->license_category === 'cargo';
        }

        // If vehicle is Public, any driver (Public or Cargo) can drive it.
        return true;
    }
    /**
     * Get the driver's profile photo (maps 'image' property used in views to 'profile_photo' column).
     */
    public function getImageAttribute()
    {
        return $this->profile_photo;
    }
}
