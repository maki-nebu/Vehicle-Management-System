<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSecurityQuestionToAllActors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'department_head',
            'directors',
            'drivers',
            'employees',
            'fuel_actors',
            'users'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    if (!Schema::hasColumn($table->getTable(), 'security_question')) {
                        $table->string('security_question')->nullable();
                    }
                    if (!Schema::hasColumn($table->getTable(), 'security_answer')) {
                        $table->string('security_answer')->nullable();
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'department_head',
            'directors',
            'drivers',
            'employees',
            'fuel_actors',
            'users'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn(['security_question', 'security_answer']);
                });
            }
        }
    }
}
