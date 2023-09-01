<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'icon',
        'image',
        'directorate_id'
    ];
    public function directorate()
    {
        return $this->belongsTo('App\Models\Directorate');
    }
}
