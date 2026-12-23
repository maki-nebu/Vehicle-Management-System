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
        Schema::create('vehicle_accident_reports', function (Blueprint $table) {
            $table->id();
            
            // A. Vehicle and Driver Information
            $table->string('vehicle_plate_number');
            $table->string('vehicle_model');
            $table->unsignedBigInteger('driver_id');
            $table->string('driver_name');
            $table->string('trip_reference_number')->nullable();
            
            // B. Accident Information
            $table->date('accident_date');
            $table->time('accident_time');
            $table->text('accident_location');
            $table->enum('accident_type', [
                'Collision with another vehicle',
                'Collision with fixed object',
                'Rollover',
                'Hit pedestrian',
                'Hit animal',
                'Single vehicle accident',
                'Other'
            ]);
            $table->text('accident_description');
            
            // C. Damage and Safety Information
            $table->enum('vehicle_damage_level', [
                'No visible damage',
                'Minor damage (scratches, dents)',
                'Moderate damage (broken lights, mirrors)',
                'Major damage (structural damage)',
                'Severe damage (vehicle inoperable)'
            ]);
            $table->enum('vehicle_safe_to_drive', ['Yes', 'No', 'Not sure'])->default('Not sure');
            $table->enum('other_vehicles_involved', ['Yes', 'No'])->default('No');
            $table->text('other_vehicles_details')->nullable();
            
            // D. Supporting Documents
            $table->json('accident_photo_paths')->nullable(); // Multiple photos
            $table->json('document_paths')->nullable(); // Police reports, etc.
            
            // Investigation & Follow-up (by Vehicle Manager)
            $table->enum('investigation_status', [
                'Reported',
                'Under Investigation',
                'Investigation Completed',
                'Resolved',
                'Closed'
            ])->default('Reported');
            $table->unsignedBigInteger('investigated_by')->nullable();
            $table->text('investigation_notes')->nullable();
            $table->timestamp('investigation_started_at')->nullable();
            $table->timestamp('investigation_completed_at')->nullable();
            
            // Insurance & Repair
            $table->boolean('insurance_claim_filed')->default(false);
            $table->string('insurance_claim_number')->nullable();
            $table->decimal('estimated_repair_cost', 10, 2)->nullable();
            $table->decimal('actual_repair_cost', 10, 2)->nullable();
            $table->enum('repair_status', [
                'Not Required',
                'Pending',
                'In Progress',
                'Completed'
            ])->default('Pending');
            
            // Police Report
            $table->boolean('police_report_filed')->default(false);
            $table->string('police_report_number')->nullable();
            $table->text('police_notes')->nullable();
            
            // Injuries & Medical
            $table->boolean('injuries_reported')->default(false);
            $table->text('injury_details')->nullable();
            $table->boolean('medical_attention_required')->default(false);
            
            // Vehicle Status After Accident
            $table->enum('vehicle_status_after_accident', [
                'Operational',
                'Limited Operation',
                'Non-Operational',
                'Total Loss'
            ])->default('Non-Operational');
            
            // Final Resolution
            $table->text('resolution_notes')->nullable();
            $table->date('resolved_date')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('driver_id');
            $table->index('vehicle_plate_number');
            $table->index('accident_date');
            $table->index('investigation_status');
            $table->index('vehicle_safe_to_drive');
            $table->index('repair_status');
            
            // Foreign keys
            // $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            // $table->foreign('investigated_by')->references('id')->on('vehicle_managers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_accident_reports');
    }
};
