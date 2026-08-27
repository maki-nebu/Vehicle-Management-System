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
        if (!Schema::hasColumn('fuel_card_pickups', 'department_head_id')) {
            Schema::table('fuel_card_pickups', function (Blueprint $table) {
                $table->unsignedBigInteger('department_head_id')->nullable()->after('director_id');
                $table->foreign('department_head_id')->references('id')->on('department_heads')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_card_pickups', function (Blueprint $table) {
            $table->dropForeign(['department_head_id']);
            $table->dropColumn('department_head_id');
        });
    }
};
