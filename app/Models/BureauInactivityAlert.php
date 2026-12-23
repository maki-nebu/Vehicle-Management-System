<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BureauInactivityAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'last_activity_at',
        'days_inactive',
        'status',
        'notified_at',
        'response_reason',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
        'notified_at' => 'datetime',
        'responded_at' => 'datetime',
    ];
}

