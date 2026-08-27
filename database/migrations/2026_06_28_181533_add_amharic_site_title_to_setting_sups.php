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
            $table->string('siteTitle_am')->nullable()->after('siteTitle');
            $table->string('siteMoto_am')->nullable()->after('SiteMoto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn(['siteTitle_am', 'siteMoto_am']);
        });
    }
};
