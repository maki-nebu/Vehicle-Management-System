<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'blog_title',
        'blog_slug',
        'description',
        'blog_image',
        'blog_category_id',
        'posted_by',
        'link_video',
        'views',
        'status',
    ];
    protected $casts = [
        'blog_image' => 'array',
    ];

    public function blogcategory()
    {
        return $this->belongsTo('App\Models\BlogCategory', 'blog_category_id');
    }
    public function comments()
    {
        return $this->hasMany('App\Models\Blog', 'id');
    }
}
