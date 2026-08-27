<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Initiative extends Model
{
    use HasFactory;
    protected $casts = [
        'initiative_photos' => 'json',
    ];

    protected $fillable = [
        'initiative_name',
        'initiative_name_am',
        'slug',
        'description',
        'description_am',
        'initiative_photo',
        'initiative_file',
        'status',
    ];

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
