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
        Schema::table('directors', function (Blueprint $table) {
            if (!Schema::hasColumn('directors', 'gender')) {
                $table->enum('gender', ['Male', 'Female'])->nullable()->after('director_name');
            }
            if (!Schema::hasColumn('directors', 'phone_numbers')) {
                $table->json('phone_numbers')->nullable()->after('gender');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('directors', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone_numbers']);
        });
    }
};
