<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'name',
        'image',
        'gallery_category_id',
    ];
    protected $casts = [
        'image' => 'array',
    ];


}
