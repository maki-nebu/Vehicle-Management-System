<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataConnection extends Model
{
    protected $fillable = [
        'request_id',
        'request_type',
        'employee_name',
        'employee_phone',
        'employee_photo',
        'department',
        'driver_name',
        'driver_phone',
        'driver_photo',
        'car_name',
        'car_code',
        'car_type',
        'car_photo'
    ];
}
