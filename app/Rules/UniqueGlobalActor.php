<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UniqueGlobalActor implements Rule
{
    protected $column;
    protected $ignoreId;
    protected $ignoreTable;

    public function __construct($column = 'email', $ignoreId = null, $ignoreTable = null)
    {
        $this->column = $column;
        $this->ignoreId = $ignoreId;
        $this->ignoreTable = $ignoreTable;
    }

    public function passes($attribute, $value)
    {
        $tables = [
            'admins', 
            'directors', 
            'department_head', 
            'drivers', 
            'fuel_actors', 
            'employees',
            'vehicle_managers'
        ];

        foreach ($tables as $table) {
            // We separate checks because if a column doesn't exist, the query throws an error.
            // A huge OR query fails if ANY column is missing in the table. By splitting, we check what exists.
            
            if ($this->column === 'phone' || $this->column === 'phone_numbers') {
                 // 1. Check 'phone' column existence & match
                 try {
                     $q = DB::table($table);
                     if ($this->ignoreId && $this->ignoreTable == $table) $q->where('id', '!=', $this->ignoreId);
                     if ($q->where('phone', $value)->exists()) return false;
                 } catch (\Exception $e) { /* Column 'phone' likely missing */ }

                 // 2. Check 'phone_numbers' column (exact string)
                 try {
                     $q = DB::table($table);
                     if ($this->ignoreId && $this->ignoreTable == $table) $q->where('id', '!=', $this->ignoreId);
                     if ($q->where('phone_numbers', $value)->exists()) return false;
                 } catch (\Exception $e) { /* Column 'phone_numbers' likely missing */ }

                 // 3. Check 'phone_numbers' as JSON array
                 try {
                     $q = DB::table($table);
                     if ($this->ignoreId && $this->ignoreTable == $table) $q->where('id', '!=', $this->ignoreId);
                     if ($q->whereJsonContains('phone_numbers', $value)->exists()) return false;
                 } catch (\Exception $e) { /* Not a JSON column or missing */ }

            } else {
                // Standard check (e.g. email)
                try {
                    $query = DB::table($table);
                    if ($this->ignoreId && $this->ignoreTable == $table) {
                        $query->where('id', '!=', $this->ignoreId);
                    }
                    $query->where($this->column, $value);
                    if ($query->exists()) {
                        return false;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        return true;
    }

    public function message()
    {
        return 'The :attribute is already registered in the system (potentially under another role).';
    }
}
