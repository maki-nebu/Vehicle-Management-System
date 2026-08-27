<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fuel_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('fuel_requests', 'driver_id')) {
                $table->unsignedBigInteger('driver_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('fuel_requests', 'vehicle_request_id')) {
                $table->unsignedBigInteger('vehicle_request_id')->nullable()->after('driver_id');
            }
            if (!Schema::hasColumn('fuel_requests', 'current_fuel_level')) {
                $table->decimal('current_fuel_level', 5, 2)->nullable()->after('reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropColumn(['driver_id', 'vehicle_request_id', 'current_fuel_level']);
        });
    }
};
