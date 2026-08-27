<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'app_notifications';

    protected $fillable = [
        'user_id', 
        'user_type',
        'title',
        'type',    
        'message',
        'data',
        'link',    // URL to view the details
        'is_read',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        // This might be polymorphic if notifications go to different tables,
        // but often a simple ID is stored and managed by logic.
        // For simplicity in this project, we assume ID matches the guard used.
        return $this->morphTo(); 
    }
}
