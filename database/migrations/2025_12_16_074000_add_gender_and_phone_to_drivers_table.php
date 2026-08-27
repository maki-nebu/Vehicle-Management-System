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
            if (!Schema::hasColumn('drivers', 'gender')) {
                $table->enum('gender', ['Male', 'Female'])->nullable()->after('password');
            }
            if (!Schema::hasColumn('drivers', 'phone_numbers')) {
                 $table->json('phone_numbers')->nullable()->after('gender');
            }
            
            // Note: The table has a 'phone' column from creation.
            // We are adding 'phone_numbers' (plural, json) to support multiple numbers as per controller logic.
            // We might want to drop 'phone' later or migrate data, but for now we just add the missing ones.
            
            if (!Schema::hasColumn('drivers', 'profile_photo')) {
                 $table->string('profile_photo')->nullable()->after('license_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone_numbers', 'profile_photo']);
        });
    }
};
