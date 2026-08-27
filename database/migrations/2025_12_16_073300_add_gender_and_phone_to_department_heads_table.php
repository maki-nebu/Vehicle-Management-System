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
        Schema::table('department_head', function (Blueprint $table) { // Correct table name
            if (!Schema::hasColumn('department_head', 'gender')) {
                $table->enum('gender', ['Male', 'Female'])->nullable()->after('password');
            }
            if (!Schema::hasColumn('department_head', 'phone_numbers')) { // Using 'phone_numbers' to match controller
                 $table->json('phone_numbers')->nullable()->after('gender');
            } else {
                 // If a column named phone or phone_number exists but we want phone_numbers as json,
                 // we might need to handle that. Typically user request implies new field or fix.
                 // Given the error was 'unknown column', we create it.
            }
             //Also check for phone_number singular if that was the old way, but controller uses phone_numbers (plural)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('department_head', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone_numbers']);
        });
    }
};
