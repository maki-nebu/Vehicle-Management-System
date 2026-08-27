<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class VehicleManager extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $table = 'vehicle_managers';
    protected $guard_name = 'vehicle_manager'; // Explicitly tell Spatie which guard to use

    protected $fillable = [
        'name',
        'email',
        'password',
        'company_name',
        'profile_photo',
        'phone_numbers',
        'gender',
        'security_question',
        'security_answer',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_numbers' => 'array',
    ];

    /**
     * Get all complaints submitted by this content manager
     */
    public function complaints()
    {
        return $this->morphMany(Complaint::class, 'complainer');
    }
}
