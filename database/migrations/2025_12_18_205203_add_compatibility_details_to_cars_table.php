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
            if (!Schema::hasColumn('cars', 'plate_country')) {
                $table->string('plate_country')->nullable()->after('plate_number');
            }
            if (!Schema::hasColumn('cars', 'plate_code')) {
                $table->string('plate_code')->nullable()->after('plate_country');
            }
            if (!Schema::hasColumn('cars', 'required_category')) {
                $table->enum('required_category', ['public', 'cargo'])->default('public')->after('plate_code');
            }
            if (!Schema::hasColumn('cars', 'required_stage')) {
                $table->integer('required_stage')->default(1)->after('required_category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['plate_country', 'plate_code', 'required_category', 'required_stage']);
        });
    }
};
