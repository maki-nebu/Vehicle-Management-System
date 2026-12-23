<?php 
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles, Notifiable;

    protected $table = 'admins';
    protected $guard = 'admin';
    protected $fillable = ['name', 'email', 'password', 'company_name', 'security_question', 'security_answer', 'profile_photo', 'image'];
}
