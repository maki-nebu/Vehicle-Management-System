<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create trip_history table to store detailed trip completion data from mobile app
     */
    public function up(): void
    {
        if (!Schema::hasTable('trip_history')) {
            Schema::create('trip_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('trip_id')->nullable();
                $table->unsignedBigInteger('driver_id');
                $table->string('driver_name');
                $table->decimal('total_distance', 10, 2)->comment('Total distance in km');
                $table->string('duration')->comment('Duration e.g. "2h 30m"');
                $table->json('route_points')->comment('Array of {latitude, longitude} points');
                $table->decimal('average_speed', 8, 2)->nullable();
                $table->decimal('max_speed', 8, 2)->nullable();
                $table->decimal('initial_fuel', 8, 2)->nullable();
                $table->decimal('final_fuel', 8, 2)->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                
                // Indexes for faster queries
                $table->index('trip_id');
                $table->index('driver_id');
                $table->index('completed_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_history');
    }
};
