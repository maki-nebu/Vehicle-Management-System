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
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->decimal('current_mileage', 10, 2)->nullable()->after('current_fuel_level');
            $table->decimal('price_per_liter', 8, 2)->nullable()->after('current_mileage');
            $table->decimal('total_price', 10, 2)->nullable()->after('price_per_liter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropColumn(['current_mileage', 'price_per_liter', 'total_price']);
        });
    }
};
