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
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('fuel_actor_employee_id')->nullable()->after('fuel_actor_id');
            $table->foreign('fuel_actor_employee_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropForeign(['fuel_actor_employee_id']);
            $table->dropColumn('fuel_actor_employee_id');
        });
    }
};
