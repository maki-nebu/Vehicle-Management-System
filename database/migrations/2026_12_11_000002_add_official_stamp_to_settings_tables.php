<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && !Schema::hasColumn('settings', 'official_stamp')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('official_stamp')->nullable()->after('favicon');
            });
        }

        if (Schema::hasTable('setting_sups') && !Schema::hasColumn('setting_sups', 'official_stamp')) {
            Schema::table('setting_sups', function (Blueprint $table) {
                $table->string('official_stamp')->nullable()->after('favicon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'official_stamp')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('official_stamp');
            });
        }

        if (Schema::hasTable('setting_sups') && Schema::hasColumn('setting_sups', 'official_stamp')) {
            Schema::table('setting_sups', function (Blueprint $table) {
                $table->dropColumn('official_stamp');
            });
        }
    }
};

