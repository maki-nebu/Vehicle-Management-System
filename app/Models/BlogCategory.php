<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'name',
        'image',
    ];

    public function blogs()
    {
        return $this->hasMany('App\Models\Blog');
    }
}
