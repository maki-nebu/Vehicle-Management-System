<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'complainer_id',
        'complainer_type',
        'department_id',
        'subject',
        'message',
        'status',
        'priority',
        'company_name',
        'ai_category',
        'ai_risk_score',
        'ai_sentiment',
        'ai_suggested_action',
        'ai_triaged',
    ];

    // Polymorphic relation to the user who complained
    public function complainer()
    {
        return $this->morphTo();
    }

    // Relation to Department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Replies
    public function replies()
    {
        return $this->hasMany(ComplaintReply::class);
    }
    
    // Helper to check if resolved
    public function isResolved()
    {
        return $this->status === 'resolved';
    }

    /**
     * Booted method to handle model events.
     */
    protected static function booted()
    {
        static::created(function ($complaint) {
            try {
                $engine = new \App\Services\SmartProcessing\SmartFleetEngine();
                $engine->triageComplaint($complaint);
            } catch (\Exception $e) {
                \Log::error("AI Triage Failed for Complaint #{$complaint->id}: " . $e->getMessage());
            }
        });
    }
}
