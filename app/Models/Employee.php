<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Authenticatable
{
    use HasRoles, Notifiable;

    protected $table = 'employees';
    protected $guard = 'employee';
    protected $guard_name = 'employee';
    protected $fillable = ['name','email','password','department_id','bureau_name','phone','address','responsibility_id', 'company_name', 'department', 'profile_photo', 'position', 'security_question', 'security_answer', 'is_fuel_manager'];

    protected $casts = [
        'is_fuel_manager' => 'boolean',
    ];
    /**
     * Get the responsibility for the employee.
     */
    public function responsibility()
    {
        return $this->belongsTo(Responsibility::class);
    }
}

