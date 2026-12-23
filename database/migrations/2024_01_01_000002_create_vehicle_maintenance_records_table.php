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
        Schema::create('vehicle_maintenance_records', function (Blueprint $table) {
            $table->id();
            
            // A. Vehicle Information
            $table->string('vehicle_plate_number');
            $table->string('vehicle_model');
            $table->integer('current_mileage');
            
            // B. Maintenance Details
            $table->enum('maintenance_type', [
                'Preventive Maintenance',
                'Corrective Maintenance',
                'Emergency Repair',
                'Scheduled Service'
            ]);
            $table->enum('maintenance_category', [
                'Engine',
                'Transmission',
                'Brakes',
                'Electrical',
                'Suspension',
                'Tires',
                'Body Work',
                'Air Conditioning',
                'General Service',
                'Other'
            ]);
            $table->text('work_description');
            
            // C. Maintenance Cost
            $table->string('service_provider');
            $table->decimal('spare_parts_cost', 10, 2)->default(0);
            $table->decimal('labour_cost', 10, 2)->default(0);
            $table->decimal('other_expenses', 10, 2)->default(0);
            $table->decimal('total_cost', 10, 2)->default(0);
            
            // D. Maintenance Dates
            $table->date('service_start_date');
            $table->date('completion_date');
            $table->date('next_maintenance_date')->nullable();
            $table->enum('maintenance_status', [
                'Scheduled',
                'In Progress',
                'Completed'
            ])->default('Scheduled');
            
            // E. Documents
            $table->json('document_paths')->nullable(); // Store multiple file paths as JSON
            
            // Additional Tracking
            $table->unsignedBigInteger('created_by'); // Vehicle Manager who created
            $table->unsignedBigInteger('service_request_id')->nullable(); // Link to service request if applicable
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('vehicle_plate_number');
            $table->index('maintenance_type');
            $table->index('maintenance_status');
            $table->index('service_start_date');
            $table->index('completion_date');
            $table->index('next_maintenance_date');
            
            // Foreign keys
            // $table->foreign('created_by')->references('id')->on('vehicle_managers')->onDelete('cascade');
            // $table->foreign('service_request_id')->references('id')->on('vehicle_service_requests')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenance_records');
    }
};
