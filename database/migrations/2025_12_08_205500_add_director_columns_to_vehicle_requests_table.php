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
            if (!Schema::hasColumn('vehicle_requests', 'director_id')) {
                $table->unsignedBigInteger('director_id')->nullable()->after('driver_id');
            }
            if (!Schema::hasColumn('vehicle_requests', 'director_accepted')) {
                $table->boolean('director_accepted')->default(false)->after('director_id');
            }
            if (!Schema::hasColumn('vehicle_requests', 'director_accepted_at')) {
                $table->timestamp('director_accepted_at')->nullable()->after('director_accepted');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $columns = ['director_id', 'director_accepted', 'director_accepted_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('vehicle_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
