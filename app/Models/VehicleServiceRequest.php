<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleServiceRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_plate_number',
        'vehicle_model',
        'driver_id',
        'driver_name',
        'service_category',
        'problem_description',
        'request_date',
        'priority',
        'current_mileage',
        'photo_path',
        'additional_comments',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'rejection_reason',
        'scheduled_date',
        'assigned_mechanic',
        'service_provider',
        'completion_date',
        'actual_cost',
        'work_completed',
    ];

    protected $casts = [
        'request_date' => 'date',
        'scheduled_date' => 'date',
        'completion_date' => 'date',
        'reviewed_at' => 'datetime',
        'actual_cost' => 'decimal:2',
        'current_mileage' => 'integer',
    ];

    /**
     * Relationships
     */
    
    // Driver who made the request
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    // Vehicle Manager who reviewed
    public function reviewer()
    {
        return $this->belongsTo(VehicleManager::class, 'reviewed_by');
    }

    // Related maintenance record (if completed)
    public function maintenanceRecord()
    {
        return $this->hasOne(VehicleMaintenanceRecord::class, 'service_request_id');
    }

    /**
     * Scopes
     */
    
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'Completed');
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'Critical');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('request_date', 'desc');
    }

    /**
     * Accessors & Mutators
     */
    
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'Pending' => 'warning',
            'Approved' => 'success',
            'Rejected' => 'danger',
            'In Progress' => 'info',
            'Completed' => 'primary',
            default => 'secondary',
        };
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'Normal' => 'success',
            'Urgent' => 'warning',
            'Critical' => 'danger',
            default => 'secondary',
        };
    }

    public function getIsCriticalAttribute()
    {
        return $this->priority === 'Critical';
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'Pending';
    }

    /**
     * Methods
     */
    
    public function approve($reviewerId, $notes = null)
    {
        $this->update([
            'status' => 'Approved',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'review_notes' => $notes,
        ]);
    }

    public function reject($reviewerId, $reason)
    {
        $this->update([
            'status' => 'Rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function schedule($date, $mechanic, $provider = null)
    {
        $this->update([
            'status' => 'Approved',
            'scheduled_date' => $date,
            'assigned_mechanic' => $mechanic,
            'service_provider' => $provider,
        ]);
    }

    public function markInProgress()
    {
        $this->update(['status' => 'In Progress']);
    }

    public function markCompleted($completionDate, $cost, $workDone)
    {
        $this->update([
            'status' => 'Completed',
            'completion_date' => $completionDate,
            'actual_cost' => $cost,
            'work_completed' => $workDone,
        ]);
    }
}
