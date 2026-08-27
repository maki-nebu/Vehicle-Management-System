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
        if (!Schema::hasColumn('directors', 'email')) {
            Schema::table('directors', function (Blueprint $table) {
                $table->string('email')->unique()->nullable();
            });
        }

        if (!Schema::hasColumn('directors', 'password')) {
            Schema::table('directors', function (Blueprint $table) {
                $table->string('password')->nullable();
            });
        }

        if (!Schema::hasColumn('directors', 'profile_photo')) {
            Schema::table('directors', function (Blueprint $table) {
                $table->string('profile_photo')->nullable();
            });
        }

        if (!Schema::hasColumn('directors', 'remember_token')) {
            Schema::table('directors', function (Blueprint $table) {
                $table->rememberToken();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('directors', function (Blueprint $table) {
            $table->dropColumn(['email', 'password', 'profile_photo', 'remember_token']);
        });
    }
};
