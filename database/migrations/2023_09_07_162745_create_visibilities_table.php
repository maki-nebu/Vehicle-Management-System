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
        Schema::create('visibilities', function (Blueprint $table) {
            $table->id();
            $table->boolean('home_counters')->default(1);
            $table->boolean('home_departments')->default(1);
            $table->boolean('home_directorates')->default(1);
            $table->boolean('home_events')->default(1);
            $table->boolean('home_services')->default(1);
            $table->boolean('home_head')->default(1);
            $table->boolean('home_testimony')->default(1);
            $table->boolean('home_news')->default(1);
            $table->boolean('home_popup')->default(1);
            $table->boolean('home_gallery')->default(1);
            $table->boolean('home_mission')->default(1);
            $table->boolean('home_app')->default(1);
            $table->boolean('home_address')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visibilities');
    }
};
