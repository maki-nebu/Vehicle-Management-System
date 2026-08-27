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
        Schema::table('cars', function (Blueprint $table) {
            $table->integer('health_score')->default(100)->after('notes');
            $table->decimal('fuel_efficiency_baseline', 8, 2)->nullable()->after('health_score');
            $table->string('ai_status')->default('optimal')->after('fuel_efficiency_baseline'); // optimal, warning, critical
        });

        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->boolean('is_anomaly')->default(false)->after('status');
            $table->text('anomaly_details')->nullable()->after('is_anomaly');
            $table->decimal('consumption_rate', 8, 2)->nullable()->after('anomaly_details'); // KM per Liter for this specific trip
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['health_score', 'fuel_efficiency_baseline', 'ai_status']);
        });

        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropColumn(['is_anomaly', 'anomaly_details', 'consumption_rate']);
        });
    }
};
