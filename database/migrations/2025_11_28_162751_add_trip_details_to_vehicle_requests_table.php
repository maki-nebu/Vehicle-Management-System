<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->string('start_location')->nullable();
            $table->string('end_location')->nullable();
            $table->string('initial_fuel')->nullable();
            $table->timestamp('trip_start_time')->nullable();
            $table->timestamp('trip_end_time')->nullable();
            $table->string('fuel_waste')->nullable();
            $table->enum('trip_status', ['scheduled', 'started', 'finished'])->default('scheduled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->dropColumn(['start_location', 'end_location', 'initial_fuel', 'trip_start_time', 'trip_end_time', 'fuel_waste', 'trip_status']);
        });
    }
};
