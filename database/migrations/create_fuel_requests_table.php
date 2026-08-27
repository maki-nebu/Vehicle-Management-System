<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('fuel_requests')) {
            Schema::create('fuel_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->nullable();
                $table->unsignedBigInteger('car_id')->nullable();
                $table->float('liters_requested');
                $table->text('reason')->nullable();
                $table->string('status')->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->dateTime('approved_date')->nullable();
                $table->string('company_name')->nullable();
                $table->timestamps();

                // Foreign keys (assuming tables exist, otherwise might need to be careful)
                // $table->foreign('employee_id')->references('id')->on('employees')->onDelete('set null');
                // $table->foreign('car_id')->references('id')->on('cars')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fuel_requests');
    }
};
