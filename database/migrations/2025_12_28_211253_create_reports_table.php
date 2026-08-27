<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->string('reference_no')->unique();
                $table->string('report_type'); // vehicle_allocation, fuel_consumption, complaints, overall_summary
                $table->string('title');
                $table->text('description')->nullable();
                $table->text('admin_remarks')->nullable();
                $table->json('filters')->nullable(); // Store the filters used to generate the report
                $table->json('stats')->nullable(); // Store statistics/summary data
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('company_name')->nullable();
                $table->boolean('is_submitted')->default(false);
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
