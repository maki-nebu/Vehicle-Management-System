<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vacancy extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    protected $fillable = [
        'job_title',
        'slug',
        'location',
        'department_id',
        'directorate_id',
        'career_level',
        'employment_type',
        'job_description',
        'job_requirements',
        'how_to_apply',
        'email',
        'phone',
    ];
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
