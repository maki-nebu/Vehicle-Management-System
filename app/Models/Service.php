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
        'directorate_id'
    ];
    public function department()
    {
        return $this->belongsTo('App\Models\Directorate', 'directorate_id');
    }
}
