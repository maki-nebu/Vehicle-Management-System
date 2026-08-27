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
            $table->string('license_category')->default('public')->change();
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->string('required_category')->default('public')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->enum('license_category', ['public', 'cargo'])->default('public')->change();
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->enum('required_category', ['public', 'cargo'])->default('public')->change();
        });
    }
};
