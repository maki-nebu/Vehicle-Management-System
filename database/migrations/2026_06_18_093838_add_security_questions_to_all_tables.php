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
        // Tables that need security questions
        $tables = [
            'super_admins',
            'admins', 
            'directors',
            'department_heads',
            'employees',
            'drivers',
            'vehicle_managers',
            'fuel_actors'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    // Add 3 security questions and answers
                    // Keep existing columns if they exist
                    if (!Schema::hasColumn($table->getTable(), 'security_question_1')) {
                        $table->string('security_question_1')->nullable()->after('password');
                        $table->string('security_answer_1')->nullable()->after('security_question_1');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'security_question_2')) {
                        $table->string('security_question_2')->nullable()->after('security_answer_1');
                        $table->string('security_answer_2')->nullable()->after('security_question_2');
                    }
                    if (!Schema::hasColumn($table->getTable(), 'security_question_3')) {
                        $table->string('security_question_3')->nullable()->after('security_answer_2');
                        $table->string('security_answer_3')->nullable()->after('security_question_3');
                    }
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
            'vehicle_managers',
            'fuel_actors'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $columns = [
                        'security_question_1',
                        'security_answer_1',
                        'security_question_2',
                        'security_answer_2',
                        'security_question_3',
                        'security_answer_3'
                    ];
                    
                    foreach ($columns as $column) {
                        if (Schema::hasColumn($table->getTable(), $column)) {
                            $table->dropColumn($column);
                        }
                    }
                });
            }
        }
    }
};
