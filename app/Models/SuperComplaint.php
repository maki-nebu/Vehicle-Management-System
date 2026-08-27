<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuperComplaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'message',
        'image',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
