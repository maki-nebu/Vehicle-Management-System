<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visibility extends Model
{
    use HasFactory;
    protected $fillable = [
        'home_counters',
        'home_departments',
        'home_directorates',
        'home_events',
        'home_services',
        'home_head',
        'home_testimony',
        'home_news',
        'home_popup',
        'home_gallery',
        'home_mission',
        'home_app',
        'home_address',
    ];

}
