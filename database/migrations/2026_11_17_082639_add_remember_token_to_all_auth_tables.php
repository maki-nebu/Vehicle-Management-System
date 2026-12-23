<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'super_admins',
            'admins',
            'directors',
            'department_heads',
            'employees',
            'drivers',
            'vehicle_managers'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'remember_token')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->rememberToken();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'super_admins',
            'admins',
            'directors',
            'department_heads',
            'employees',
            'drivers',
            'vehicle_managers'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'remember_token')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropColumn('remember_token');
                });
            }
        }
    }
};
