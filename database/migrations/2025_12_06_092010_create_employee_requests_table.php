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
        Schema::create('employee_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id'); // Removed constraint
            $table->string('destination');
            $table->string('start_location');
            $table->string('end_location')->nullable();
            $table->string('purpose');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            
            // Dept Head columns
            $table->enum('dept_head_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('dept_head_id')->nullable(); // No constraint to avoid circular/complex dependency for now, or use 'department_head' table
            $table->timestamp('dept_head_approved_at')->nullable();
            $table->timestamp('dept_head_rejected_at')->nullable();
            $table->text('dept_head_rejection_reason')->nullable();

            // Vehicle Assignment
            $table->foreignId('vehicle_id')->nullable();
            $table->foreignId('driver_id')->nullable();
            $table->text('notes')->nullable();

            // Trip Tracking
            $table->enum('trip_status', ['scheduled', 'started', 'finished'])->default('scheduled');
            $table->timestamp('trip_start_time')->nullable();
            $table->timestamp('trip_end_time')->nullable();
            $table->string('initial_fuel')->nullable();
            $table->string('fuel_waste')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_requests');
    }
};
