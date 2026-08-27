<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'replier_id',
        'replier_type',
        'message',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    // Polymorphic relation to the user who replied
    public function replier()
    {
        return $this->morphTo();
    }
}
