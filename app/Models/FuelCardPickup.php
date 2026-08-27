<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelCardPickup extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'submitter_name',
        'company_name',
        'card_amount',
        'received_confirmation',
        'status',
        'admin_id',
        'vehicle_manager_id',
        'director_id',
        'department_head_id',
        'director_notes',
        'approved_at',
    ];

    protected $casts = [
        'received_confirmation' => 'boolean',
        'card_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the admin who created this request
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Get the vehicle manager who created this request
     */
    public function vehicleManager()
    {
        return $this->belongsTo(VehicleManager::class, 'vehicle_manager_id');
    }


    /**
     * Get the director assigned to this request
     */
    public function director()
    {
        return $this->belongsTo(Director::class, 'director_id');
    }

    /**
     * Get the department head associated with this request
     */
    public function departmentHead()
    {
        return $this->belongsTo(DepartmentHead::class, 'department_head_id');
    }
}
