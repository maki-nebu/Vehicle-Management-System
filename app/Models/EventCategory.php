<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventCategory extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'name',
        'image',
    ];

    public function events()
    {
        return $this->hasMany('App\Models\Event');
    }
}
