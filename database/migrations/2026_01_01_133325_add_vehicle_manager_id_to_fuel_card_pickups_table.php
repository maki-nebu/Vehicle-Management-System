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
        Schema::table('fuel_card_pickups', function (Blueprint $table) {
            $table->foreignId('vehicle_manager_id')->nullable()->after('admin_id')->constrained('vehicle_managers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_card_pickups', function (Blueprint $table) {
            $table->dropForeign(['vehicle_manager_id']);
            $table->dropColumn('vehicle_manager_id');
        });
    }
};
