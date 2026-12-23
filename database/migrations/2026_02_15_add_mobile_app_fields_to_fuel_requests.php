<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add mobile app fields to fuel_requests table to match what Flutter app sends
     */
    public function up(): void
    {
        if (Schema::hasTable('fuel_requests')) {
            Schema::table('fuel_requests', function (Blueprint $table) {
                // Add driver_id if not already present
                if (!Schema::hasColumn('fuel_requests', 'driver_id')) {
                    $table->unsignedBigInteger('driver_id')->nullable()->after('id');
                }
                
                // Add fields for mobile app fuel request details
                if (!Schema::hasColumn('fuel_requests', 'car_name')) {
                    $table->string('car_name')->nullable()->after('car_id');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'car_code')) {
                    $table->string('car_code')->nullable()->after('car_name');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'current_fuel_level')) {
                    $table->integer('current_fuel_level')->nullable()->comment('Fuel level % at time of request')->after('car_code');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'current_mileage')) {
                    $table->integer('current_mileage')->nullable()->after('current_fuel_level');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'price_per_liter')) {
                    $table->decimal('price_per_liter', 10, 2)->nullable()->after('liters_requested');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'total_price')) {
                    $table->decimal('total_price', 10, 2)->nullable()->after('price_per_liter');
                }
                
                if (!Schema::hasColumn('fuel_requests', 'requested_at')) {
                    $table->timestamp('requested_at')->nullable()->after('total_price');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('fuel_requests')) {
            Schema::table('fuel_requests', function (Blueprint $table) {
                if (Schema::hasColumn('fuel_requests', 'driver_id')) {
                    $table->dropColumn('driver_id');
                }
                if (Schema::hasColumn('fuel_requests', 'car_name')) {
                    $table->dropColumn('car_name');
                }
                if (Schema::hasColumn('fuel_requests', 'car_code')) {
                    $table->dropColumn('car_code');
                }
                if (Schema::hasColumn('fuel_requests', 'current_fuel_level')) {
                    $table->dropColumn('current_fuel_level');
                }
                if (Schema::hasColumn('fuel_requests', 'current_mileage')) {
                    $table->dropColumn('current_mileage');
                }
                if (Schema::hasColumn('fuel_requests', 'price_per_liter')) {
                    $table->dropColumn('price_per_liter');
                }
                if (Schema::hasColumn('fuel_requests', 'total_price')) {
                    $table->dropColumn('total_price');
                }
                if (Schema::hasColumn('fuel_requests', 'requested_at')) {
                    $table->dropColumn('requested_at');
                }
            });
        }
    }
};
