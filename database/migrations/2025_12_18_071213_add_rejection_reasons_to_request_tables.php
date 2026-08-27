<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('company_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('company_requests', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
        });

        Schema::table('employee_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_requests', 'dept_head_rejection_reason')) {
                $table->text('dept_head_rejection_reason')->nullable()->after('dept_head_status');
            }
            if (!Schema::hasColumn('employee_requests', 'admin_rejection_reason')) {
                $table->text('admin_rejection_reason')->nullable()->after('status');
            }
        });

        Schema::table('vehicle_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicle_requests', 'admin_rejection_reason')) {
                $table->text('admin_rejection_reason')->nullable()->after('status');
            }
        });

        Schema::table('fuel_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('fuel_requests', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('company_requests', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });

        Schema::table('employee_requests', function (Blueprint $table) {
            $table->dropColumn(['dept_head_rejection_reason', 'admin_rejection_reason']);
        });

        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->dropColumn('admin_rejection_reason');
        });

        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });
    }
};
