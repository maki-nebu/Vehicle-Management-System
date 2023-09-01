<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directorate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'department_id',
        'description',
        'message',
        'photo',
        'director_name',
        'director_photo',
    ];

    public function department()
    {
        return $this->belongsTo('App\Models\Department', 'department_id');
    }
    public function services()
    {
        return $this->hasMany('App\Models\Service');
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
