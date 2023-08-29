<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'image',
        'title_am',
        'subtitle_am',
        'title_en',
        'subtitle_en',
        'title_or',
        'subtitle_or'
    ];
}
