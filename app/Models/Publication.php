<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'publication_category_id',
        'description',
        'file',
        'cover_image'
    ];
    public function publicationcategory()
    {
        return $this->belongsTo('App\Models\PublicationCategory', 'publication_category_id');
    }
}
