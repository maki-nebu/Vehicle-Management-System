<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_name',
        'slug',
        'description',
        'director_name',
        'director_photo',
        'department_photo',
        'vice_director',
        'icon',
        'vice_director_photo',
    ];
    public function directorates()
    {
        return $this->hasMany(Directorate::class);
    }


    public function getAcronymAttribute($name)
    {
        $words = explode(' ', $name);
        $acronym = '';

        foreach ($words as $word) {
            $acronym .= strtoupper(substr($word, 0, 1));
        }

        return $acronym;
    }

}
