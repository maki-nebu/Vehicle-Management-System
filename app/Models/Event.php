<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'event_category_id',
        'description',
        'venue_location',
        'venue_name',
        'start_date',
        'end_date',
        'organiser_name',
        'event_images',
    ];
    protected $casts = [
        'event_images' => 'array',
    ];


    public function eventcategory()
    {
        return $this->belongsTo('App\Models\EventCategory', 'event_category_id');
    }
    
}
