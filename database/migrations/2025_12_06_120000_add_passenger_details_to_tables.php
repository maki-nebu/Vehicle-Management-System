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
        // Add capacity to cars table
        Schema::table('cars', function (Blueprint $table) {
            if (!Schema::hasColumn('cars', 'capacity')) {
                $table->integer('capacity')->default(4)->after('type'); // Default to 4 passengers
            }
        });

        // Add passengers to vehicle_requests table
        Schema::table('vehicle_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicle_requests', 'passengers')) {
                $table->integer('passengers')->default(1)->after('purpose');
            }
        });

        // Add passengers to employee_requests table
        Schema::table('employee_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_requests', 'passengers')) {
                $table->integer('passengers')->default(1)->after('purpose');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            if (Schema::hasColumn('cars', 'capacity')) {
                $table->dropColumn('capacity');
            }
        });

        Schema::table('vehicle_requests', function (Blueprint $table) {
            if (Schema::hasColumn('vehicle_requests', 'passengers')) {
                $table->dropColumn('passengers');
            }
        });

        Schema::table('employee_requests', function (Blueprint $table) {
            if (Schema::hasColumn('employee_requests', 'passengers')) {
                $table->dropColumn('passengers');
            }
        });
    }
};
