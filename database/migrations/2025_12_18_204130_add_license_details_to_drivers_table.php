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
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'license_category')) {
                $table->enum('license_category', ['public', 'cargo'])->default('public')->after('license_number');
            }
            if (!Schema::hasColumn('drivers', 'license_stage')) {
                $table->integer('license_stage')->default(1)->after('license_category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['license_category', 'license_stage']);
        });
    }
};
