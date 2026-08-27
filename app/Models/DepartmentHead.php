<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class DepartmentHead extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $table = 'department_head';
    protected $guard = 'department_head';
    public $guard_name = 'department_head';

    protected $fillable = [
        'name',
        'email',
        'password',
        'gender',
        'phone_numbers',
        'company_name',
        'profile_photo',
        'employee_number',
        'department',
        'department_id',
        'security_question',
        'security_answer',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_numbers' => 'array',
    ];
}
