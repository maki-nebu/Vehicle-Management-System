<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('no_technicians')->default(0);
            $table->integer('no_clients')->default(0);
            $table->integer('no_projects')->default(0);
            $table->integer('no_experience')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['no_technicians', 'no_clients', 'no_projects', 'no_experience']);
        });
    }
};