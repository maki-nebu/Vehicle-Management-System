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
            $table->text('keywords_am')->nullable()->after('keywords');
            $table->text('sitedescription_am')->nullable()->after('sitedescription');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn(['keywords_am', 'sitedescription_am']);
        });
    }
};
