<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class FuelActor extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $table = 'fuel_actors';
    protected $guard_name = 'fuel_actor';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'company_id',
        'company_name',
        'gender',
        'phone_numbers',
        'profile_photo',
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

    public function complaints()
    {
        return $this->morphMany(Complaint::class, 'complainer');
    }
}
