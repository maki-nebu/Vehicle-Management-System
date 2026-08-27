<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'destination',
        'start_location',
        'end_location',
        'purpose',
        'passengers',
        'passenger_name',
        'start_at',
        'end_at',
        'status',
        'is_urgent',
        'dept_head_status',
        'dept_head_id',
        'dept_head_approved_at',
        'dept_head_rejected_at',
        'dept_head_rejection_reason',
        'vehicle_id',
        'driver_id',
        'notes',
        'trip_status',
        'trip_start_time',
        'trip_end_time',
        'initial_fuel',
        'fuel_waste',
        'calendar_mode',
        'start_at_ec',
        'end_at_ec',
        'admin_rejection_reason',
    ];

    /**
     * Get the employee that owns the request.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the department head that approved/rejected the request.
     */
    public function departmentHead()
    {
        return $this->belongsTo(DepartmentHead::class, 'dept_head_id');
    }

    /**
     * Get the vehicle assigned to the request.
     */
    public function vehicle()
    {
        return $this->belongsTo(Car::class, 'vehicle_id');
    }

    /**
     * Get the driver assigned to the request.
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
