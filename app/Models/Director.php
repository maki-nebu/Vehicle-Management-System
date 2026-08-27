<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Director extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'director_name',
        'director_work',
        'email',
        'password',
        'gender',
        'phone_numbers',
        'profile_photo',
        'company_name',
        'car_name',
        'plate_number',
        'car_type',
        'driver_name',
        'security_question',
        'security_answer',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_numbers' => 'array',
        'email_verified_at' => 'datetime',
    ];
}
