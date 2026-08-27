<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responsibility extends Model
{
    protected $fillable = ['name', 'description'];

    /**
     * Get the employees for this responsibility.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
