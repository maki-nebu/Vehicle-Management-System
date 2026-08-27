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
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->boolean('ai_enabled')->default(true);
            $table->integer('ai_fuel_anomaly_threshold')->default(30);
            $table->integer('ai_health_warning_threshold')->default(75);
            $table->integer('ai_health_critical_threshold')->default(40);
            $table->string('ai_model_name')->nullable()->default('GPT-4o');
            $table->string('ai_api_key')->nullable();
            $table->boolean('ai_ocr_enabled')->default(true);
            $table->boolean('ai_mission_control_enabled')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn([
                'ai_enabled', 'ai_fuel_anomaly_threshold', 'ai_health_warning_threshold', 
                'ai_health_critical_threshold', 'ai_model_name', 'ai_api_key', 
                'ai_ocr_enabled', 'ai_mission_control_enabled'
            ]);
        });
    }
};
