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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('primary_color')->nullable()->default('#1a1a2e');
            $table->string('secondary_color')->nullable()->default('#f59e0b');
            $table->string('header_color')->nullable()->default('#1a1a2e');
            $table->string('footer_color')->nullable()->default('#1a1a2e');
            $table->string('font_color')->nullable()->default('#334155');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'secondary_color', 'header_color', 'footer_color', 'font_color']);
        });
    }
};
