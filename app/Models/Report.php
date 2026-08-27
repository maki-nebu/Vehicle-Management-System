<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Report extends Model
{
    protected $fillable = [
        'reference_no',
        'report_type',
        'title',
        'description',
        'admin_remarks',
        'filters',
        'stats',
        'is_submitted',
        'admin_id',
        'file_path',
        'super_admin_file',
        'created_by',
        'company_name',
        'reply',
        'replied_at',
        'reply_read',
        'is_seen_by_super_admin'
    ];
    
    protected $casts = [
        'filters' => 'array',
        'stats' => 'array',
        'is_submitted' => 'boolean',
        'replied_at' => 'datetime',
        'reply_read' => 'boolean',
        'is_seen_by_super_admin' => 'boolean'
    ];
}
