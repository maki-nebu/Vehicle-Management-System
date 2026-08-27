<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLink extends Model
{
    protected $table = 'notification_links';
    
    public $timestamps = false; // We only have created_at, managed by DB default usually, but let's be explicit

    protected $fillable = [
        'notification_id',
        'action',
        'receiver_role',
        'vehicle_request_id',
        'fuel_request_id',
        'route_name',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }
}
