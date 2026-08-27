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
        Schema::table('vehicle_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicle_requests', 'dept_head_status')) {
                $table->string('dept_head_status')->nullable()->default('pending');
            }
            if (!Schema::hasColumn('vehicle_requests', 'dept_head_approved_at')) {
                $table->timestamp('dept_head_approved_at')->nullable();
            }
            if (!Schema::hasColumn('vehicle_requests', 'dept_head_rejected_at')) {
                $table->timestamp('dept_head_rejected_at')->nullable();
            }
            if (!Schema::hasColumn('vehicle_requests', 'dept_head_rejection_reason')) {
                $table->text('dept_head_rejection_reason')->nullable();
            }
            if (!Schema::hasColumn('vehicle_requests', 'dept_head_id')) {
                $table->unsignedBigInteger('dept_head_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $columns = ['dept_head_status', 'dept_head_approved_at', 'dept_head_rejected_at', 'dept_head_rejection_reason', 'dept_head_id'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('vehicle_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
