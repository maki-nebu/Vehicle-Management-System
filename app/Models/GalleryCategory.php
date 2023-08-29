<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryCategory extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'name',
        'image',
        'gallery_category_id',
    ];

    public function galleries()
    {
        return $this->hasMany('App\Models\Gallery');
    }
}
