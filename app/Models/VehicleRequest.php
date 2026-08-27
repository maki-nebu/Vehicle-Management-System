<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRequest extends Model {
    protected $fillable = [
        'department_head_id',
        'end_location',
        'start_location',
        'start_at',
        'end_at',
        'purpose',
        'passenger_name',
        'status',
        'vehicle_id',
        'driver_id',
        'notes',
        'trip_status',
        'trip_start_time',
        'trip_end_time',
        'initial_fuel',
        'fuel_waste',
        'director_id',
        'employee_id',
        'calendar_mode',
        'start_at_ec',
        'end_at_ec',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'trip_start_time' => 'datetime',
        'trip_end_time' => 'datetime',
    ];

    public function employee(){ return $this->belongsTo(Employee::class); }
    public function departmentHead(){ return $this->belongsTo(DepartmentHead::class); }
    public function director(){ return $this->belongsTo(Director::class); }
    public function vehicle(){ return $this->belongsTo(Car::class, 'vehicle_id'); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    public function bureau(){ return $this->belongsTo(Bureau::class); }
}
