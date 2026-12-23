<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleMaintenanceRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_plate_number',
        'vehicle_model',
        'current_mileage',
        'maintenance_type',
        'maintenance_category',
        'work_description',
        'service_provider',
        'spare_parts_cost',
        'labour_cost',
        'other_expenses',
        'total_cost',
        'service_start_date',
        'completion_date',
        'next_maintenance_date',
        'maintenance_status',
        'document_paths',
        'created_by',
        'service_request_id',
        'notes',
    ];

    protected $casts = [
        'service_start_date' => 'date',
        'completion_date' => 'date',
        'next_maintenance_date' => 'date',
        'spare_parts_cost' => 'decimal:2',
        'labour_cost' => 'decimal:2',
        'other_expenses' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'current_mileage' => 'integer',
        'document_paths' => 'array',
    ];

    /**
     * Boot method to calculate total cost
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            $record->total_cost = 
                $record->spare_parts_cost + 
                $record->labour_cost + 
                $record->other_expenses;
        });
    }

    /**
     * Relationships
     */
    
    public function creator()
    {
        return $this->belongsTo(VehicleManager::class, 'created_by');
    }

    public function serviceRequest()
    {
        return $this->belongsTo(VehicleServiceRequest::class, 'service_request_id');
    }

    /**
     * Scopes
     */
    
    public function scopeCompleted($query)
    {
        return $query->where('maintenance_status', 'Completed');
    }

    public function scopeInProgress($query)
    {
        return $query->where('maintenance_status', 'In Progress');
    }

    public function scopeScheduled($query)
    {
        return $query->where('maintenance_status', 'Scheduled');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('completion_date', 'desc');
    }

    public function scopeByVehicle($query, $plateNumber)
    {
        return $query->where('vehicle_plate_number', $plateNumber);
    }

    public function scopeDueForService($query)
    {
        return $query->whereNotNull('next_maintenance_date')
                    ->where('next_maintenance_date', '<=', now()->addDays(7));
    }

    /**
     * Accessors
     */
    
    public function getStatusColorAttribute()
    {
        return match($this->maintenance_status) {
            'Completed' => 'success',
            'In Progress' => 'warning',
            'Scheduled' => 'info',
            default => 'secondary',
        };
    }

    public function getIsCompletedAttribute()
    {
        return $this->maintenance_status === 'Completed';
    }

    public function getFormattedTotalCostAttribute()
    {
        return number_format($this->total_cost, 2);
    }

    public function getHasDocumentsAttribute()
    {
        return !empty($this->document_paths);
    }

    /**
     * Methods
     */
    
    public function markCompleted()
    {
        $this->update([
            'maintenance_status' => 'Completed',
            'completion_date' => now(),
        ]);
    }

    public function markInProgress()
    {
        $this->update(['maintenance_status' => 'In Progress']);
    }

    public function addDocument($path)
    {
        $documents = $this->document_paths ?? [];
        $documents[] = $path;
        $this->update(['document_paths' => $documents]);
    }

    public function removeDocument($path)
    {
        $documents = $this->document_paths ?? [];
        $documents = array_filter($documents, fn($doc) => $doc !== $path);
        $this->update(['document_paths' => array_values($documents)]);
    }
}
