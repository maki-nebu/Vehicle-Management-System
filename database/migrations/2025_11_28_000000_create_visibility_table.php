<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visibilities')) {
            Schema::create('visibilities', function (Blueprint $table) {
            $table->id();
            $table->boolean('home_counters')->default(0);
            $table->boolean('home_departments')->default(0);
            $table->boolean('home_directorates')->default(0);
            $table->boolean('home_events')->default(0);
            $table->boolean('home_services')->default(0);
            $table->boolean('home_head')->default(0);
            $table->boolean('home_testimony')->default(0);
            $table->boolean('home_news')->default(0);
            $table->boolean('home_popup')->default(0);
            $table->boolean('home_gallery')->default(0);
            $table->boolean('home_mission')->default(0);
            $table->boolean('home_app')->default(0);
            $table->boolean('home_address')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visibilities');
    }
    
};

