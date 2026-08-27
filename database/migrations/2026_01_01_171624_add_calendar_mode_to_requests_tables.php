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
        Schema::table('employee_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_requests', 'calendar_mode')) {
                $table->string('calendar_mode')->nullable()->after('status');
            }
            if (!Schema::hasColumn('employee_requests', 'start_at_ec')) {
                $table->string('start_at_ec')->nullable()->after('calendar_mode');
            }
            if (!Schema::hasColumn('employee_requests', 'end_at_ec')) {
                $table->string('end_at_ec')->nullable()->after('start_at_ec');
            }
        });

        Schema::table('vehicle_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicle_requests', 'calendar_mode')) {
                $table->string('calendar_mode')->nullable()->after('status');
            }
            if (!Schema::hasColumn('vehicle_requests', 'start_at_ec')) {
                $table->string('start_at_ec')->nullable()->after('calendar_mode');
            }
            if (!Schema::hasColumn('vehicle_requests', 'end_at_ec')) {
                $table->string('end_at_ec')->nullable()->after('start_at_ec');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_requests', function (Blueprint $table) {
            $table->dropColumn(['calendar_mode', 'start_at_ec', 'end_at_ec']);
        });

        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->dropColumn(['calendar_mode', 'start_at_ec', 'end_at_ec']);
        });
    }
};
