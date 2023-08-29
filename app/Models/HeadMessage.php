<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadMessage extends Model
{
    use HasFactory;
    protected $fillable = [
        'full_name',
        'full_name_am',
        'full_name_or',
        'message',
        'message_am',
        'message_or',
        'intro',
        'intro_am',
        'intro_or',
        'photo',
    ];
}
