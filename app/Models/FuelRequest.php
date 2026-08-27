<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelRequest extends Model
{
    protected $fillable = [
        'driver_id',
        'employee_id',
        'car_id',
        'vehicle_request_id',
        'liters_requested',
        'liters_given',
        'reason',
        'current_fuel_level',
        'current_mileage',
        'price_per_liter',
        'total_price',
        'status',
        'approved_by',
        'approved_date',
        'company_name',
        'receipt_path',
        'fuel_given_date',
        'fuel_actor_accepted_at',
        'assigned_by',
        'fuel_actor_employee_id'
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function vehicleRequest()
    {
        return $this->belongsTo(VehicleRequest::class);
    }



    public function assignedByAdmin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'assigned_by');
    }



    public function fuelActorEmployee()
    {
        return $this->belongsTo(Employee::class, 'fuel_actor_employee_id');
    }
}
