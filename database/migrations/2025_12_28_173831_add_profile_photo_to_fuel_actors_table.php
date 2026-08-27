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
        Schema::table('fuel_actors', function (Blueprint $table) {
            if (!Schema::hasColumn('fuel_actors', 'profile_photo')) {
                $table->string('profile_photo')->nullable();
            }
            if (!Schema::hasColumn('fuel_actors', 'gender')) {
                $table->string('gender')->nullable();
            }
            if (!Schema::hasColumn('fuel_actors', 'station_location')) {
                $table->string('station_location')->nullable();
            }
            if (!Schema::hasColumn('fuel_actors', 'security_question')) {
                $table->string('security_question')->nullable();
            }
            if (!Schema::hasColumn('fuel_actors', 'security_answer')) {
                $table->string('security_answer')->nullable();
            }
            if (!Schema::hasColumn('fuel_actors', 'fuel_actor_photo')) {
                $table->string('fuel_actor_photo')->nullable(); // Adding this just in case, based on previous controller usage
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_actors', function (Blueprint $table) {
            $table->dropColumn(['profile_photo', 'gender', 'station_location', 'security_question', 'security_answer', 'fuel_actor_photo']);
        });
    }
};
