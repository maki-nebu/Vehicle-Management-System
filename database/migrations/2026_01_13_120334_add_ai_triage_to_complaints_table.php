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
        Schema::table('complaints', function (Blueprint $table) {
            $table->string('ai_category')->nullable()->after('priority');
            $table->integer('ai_risk_score')->nullable()->after('ai_category')->comment('Scale 1-10');
            $table->string('ai_sentiment')->nullable()->after('ai_risk_score');
            $table->text('ai_suggested_action')->nullable()->after('ai_sentiment');
            $table->boolean('ai_triaged')->default(false)->after('ai_suggested_action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['ai_category', 'ai_risk_score', 'ai_sentiment', 'ai_suggested_action', 'ai_triaged']);
        });
    }
};
