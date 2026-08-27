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
        Schema::create('data_connections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->string('request_type'); // 'vehicle' (Dept Head) or 'employee'
            
            // Employee / Requester Info
            $table->string('employee_name')->nullable();
            $table->string('employee_phone')->nullable();
            $table->string('employee_photo')->nullable();
            $table->string('department')->nullable();
            
            // Driver Info
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->string('driver_photo')->nullable();
            
            // Car Info
            $table->string('car_name')->nullable();
            $table->string('car_code')->nullable(); // plate number/code
            $table->string('car_type')->nullable();
            $table->string('car_photo')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_connections');
    }
};
