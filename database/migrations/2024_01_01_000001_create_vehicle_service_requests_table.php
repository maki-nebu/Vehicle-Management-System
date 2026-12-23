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
        Schema::create('vehicle_service_requests', function (Blueprint $table) {
            $table->id();
            
            // A. Vehicle Information
            $table->string('vehicle_plate_number');
            $table->string('vehicle_model');
            $table->unsignedBigInteger('driver_id');
            $table->string('driver_name');
            
            // B. Service Information
            $table->string('service_category');
            $table->text('problem_description');
            $table->date('request_date');
            $table->enum('priority', ['Normal', 'Urgent', 'Critical'])->default('Normal');
            
            // C. Supporting Information
            $table->integer('current_mileage');
            $table->string('photo_path')->nullable();
            $table->text('additional_comments')->nullable();
            
            // Status & Tracking
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'In Progress', 'Completed'])
                  ->default('Pending');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Scheduled Service Details (if approved)
            $table->date('scheduled_date')->nullable();
            $table->string('assigned_mechanic')->nullable();
            $table->string('service_provider')->nullable();
            
            // Completion Details
            $table->date('completion_date')->nullable();
            $table->decimal('actual_cost', 10, 2)->nullable();
            $table->text('work_completed')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('driver_id');
            $table->index('vehicle_plate_number');
            $table->index('status');
            $table->index('request_date');
            $table->index('priority');
            
            // Foreign keys (adjust table names as per your schema)
            // $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            // $table->foreign('reviewed_by')->references('id')->on('vehicle_managers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_service_requests');
    }
};
