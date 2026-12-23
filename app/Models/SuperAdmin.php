<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class SuperAdmin extends Authenticatable
{
    use HasRoles, Notifiable;

    protected $table = 'super_admins';
    protected $guard = 'super_admin';
    protected $fillable = ['name','email','password', 'profile_photo', 'image', 'security_question', 'security_answer'];
}
