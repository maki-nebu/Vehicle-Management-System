<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleAccidentReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_plate_number',
        'vehicle_model',
        'driver_id',
        'driver_name',
        'trip_reference_number',
        'accident_date',
        'accident_time',
        'accident_location',
        'accident_type',
        'accident_description',
        'vehicle_damage_level',
        'vehicle_safe_to_drive',
        'other_vehicles_involved',
        'other_vehicles_details',
        'accident_photo_paths',
        'document_paths',
        'investigation_status',
        'investigated_by',
        'investigation_notes',
        'investigation_started_at',
        'investigation_completed_at',
        'insurance_claim_filed',
        'insurance_claim_number',
        'estimated_repair_cost',
        'actual_repair_cost',
        'repair_status',
        'police_report_filed',
        'police_report_number',
        'police_notes',
        'injuries_reported',
        'injury_details',
        'medical_attention_required',
        'vehicle_status_after_accident',
        'resolution_notes',
        'resolved_date',
    ];

    protected $casts = [
        'accident_date' => 'date',
        'resolved_date' => 'date',
        'investigation_started_at' => 'datetime',
        'investigation_completed_at' => 'datetime',
        'insurance_claim_filed' => 'boolean',
        'police_report_filed' => 'boolean',
        'injuries_reported' => 'boolean',
        'medical_attention_required' => 'boolean',
        'estimated_repair_cost' => 'decimal:2',
        'actual_repair_cost' => 'decimal:2',
        'accident_photo_paths' => 'array',
        'document_paths' => 'array',
    ];

    /**
     * Relationships
     */
    
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function investigator()
    {
        return $this->belongsTo(VehicleManager::class, 'investigated_by');
    }

    /**
     * Scopes
     */
    
    public function scopeReported($query)
    {
        return $query->where('investigation_status', 'Reported');
    }

    public function scopeUnderInvestigation($query)
    {
        return $query->where('investigation_status', 'Under Investigation');
    }

    public function scopeResolved($query)
    {
        return $query->where('investigation_status', 'Resolved');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('accident_date', 'desc');
    }

    public function scopeWithInjuries($query)
    {
        return $query->where('injuries_reported', true);
    }

    public function scopeCriticalDamage($query)
    {
        return $query->whereIn('vehicle_damage_level', [
            'Major damage (structural damage)',
            'Severe damage (vehicle inoperable)'
        ]);
    }

    public function scopeUnsafeToDrive($query)
    {
        return $query->where('vehicle_safe_to_drive', 'No');
    }

    /**
     * Accessors
     */
    
    public function getInvestigationStatusColorAttribute()
    {
        return match($this->investigation_status) {
            'Reported' => 'warning',
            'Under Investigation' => 'info',
            'Investigation Completed' => 'primary',
            'Resolved' => 'success',
            'Closed' => 'secondary',
            default => 'secondary',
        };
    }

    public function getSeverityLevelAttribute()
    {
        return match($this->vehicle_damage_level) {
            'No visible damage' => 'Minor',
            'Minor damage (scratches, dents)' => 'Minor',
            'Moderate damage (broken lights, mirrors)' => 'Moderate',
            'Major damage (structural damage)' => 'Major',
            'Severe damage (vehicle inoperable)' => 'Critical',
            default => 'Unknown',
        };
    }

    public function getSeverityColorAttribute()
    {
        return match($this->severity_level) {
            'Minor' => 'success',
            'Moderate' => 'warning',
            'Major' => 'danger',
            'Critical' => 'dark',
            default => 'secondary',
        };
    }

    public function getHasPhotosAttribute()
    {
        return !empty($this->accident_photo_paths);
    }

    public function getHasDocumentsAttribute()
    {
        return !empty($this->document_paths);
    }

    public function getIsUnderInvestigationAttribute()
    {
        return $this->investigation_status === 'Under Investigation';
    }

    public function getIsResolvedAttribute()
    {
        return $this->investigation_status === 'Resolved';
    }

    public function getHasInsuranceClaimAttribute()
    {
        return $this->insurance_claim_filed && !empty($this->insurance_claim_number);
    }

    /**
     * Methods
     */
    
    public function startInvestigation($investigatorId)
    {
        $this->update([
            'investigation_status' => 'Under Investigation',
            'investigated_by' => $investigatorId,
            'investigation_started_at' => now(),
        ]);
    }

    public function completeInvestigation($notes)
    {
        $this->update([
            'investigation_status' => 'Investigation Completed',
            'investigation_notes' => $notes,
            'investigation_completed_at' => now(),
        ]);
    }

    public function resolve($resolutionNotes)
    {
        $this->update([
            'investigation_status' => 'Resolved',
            'resolution_notes' => $resolutionNotes,
            'resolved_date' => now(),
        ]);
    }

    public function fileInsuranceClaim($claimNumber)
    {
        $this->update([
            'insurance_claim_filed' => true,
            'insurance_claim_number' => $claimNumber,
        ]);
    }

    public function addPhoto($path)
    {
        $photos = $this->accident_photo_paths ?? [];
        $photos[] = $path;
        $this->update(['accident_photo_paths' => $photos]);
    }

    public function addDocument($path)
    {
        $documents = $this->document_paths ?? [];
        $documents[] = $path;
        $this->update(['document_paths' => $documents]);
    }

    public function updateRepairStatus($status, $actualCost = null)
    {
        $data = ['repair_status' => $status];
        if ($actualCost !== null) {
            $data['actual_repair_cost'] = $actualCost;
        }
        $this->update($data);
    }
}
