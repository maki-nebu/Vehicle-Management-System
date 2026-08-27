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
            if (!Schema::hasColumn('fuel_actors', 'gender')) {
                $table->enum('gender', ['Male', 'Female'])->nullable()->after('password');
            }
            if (!Schema::hasColumn('fuel_actors', 'phone_numbers')) {
                 $table->json('phone_numbers')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('fuel_actors', 'profile_photo')) {
                 $table->string('profile_photo')->nullable()->after('phone_numbers');
            }
            if (!Schema::hasColumn('fuel_actors', 'company_name')) {
                 $table->string('company_name')->nullable()->after('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_actors', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone_numbers', 'profile_photo', 'company_name']);
        });
    }
};
