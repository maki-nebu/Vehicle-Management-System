<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'description', 'company_name'];

    /**
     * Get the department head for this department.
     */
    public function departmentHead()
    {
        return $this->hasOne(DepartmentHead::class, 'department_id', 'id');
    }


    /**
     * Get all employees in this department.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Check if department is assigned to a department head.
     */
    public function isAssigned()
    {
        return $this->departmentHead()->exists();
    }
}
