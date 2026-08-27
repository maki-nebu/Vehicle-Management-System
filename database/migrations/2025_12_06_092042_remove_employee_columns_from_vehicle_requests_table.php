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
        $columns = [
            'employee_id',
            'dept_head_status',
            'dept_head_id',
            'dept_head_approved_at',
            'dept_head_rejected_at',
            'dept_head_rejection_reason'
        ];

        $columnsToDrop = [];

        foreach ($columns as $column) {
            if (Schema::hasColumn('vehicle_requests', $column)) {
                $columnsToDrop[] = $column;
            }
        }

        if (!empty($columnsToDrop)) {
            Schema::table('vehicle_requests', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            //
        });
    }
};
