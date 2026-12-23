<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Save to: app/Models/FuelRequest.php
 */
class FuelRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'car_id',
        'car_name',
        'car_code',
        'current_fuel_level',
        'current_mileage',
        'liters',
        'price_per_liter',
        'total_price',
        'reason',
        'status',
        'requested_at',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'current_fuel_level' => 'integer',
        'current_mileage' => 'integer',
        'liters' => 'decimal:2',
        'price_per_liter' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
