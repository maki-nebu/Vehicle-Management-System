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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('job_title')->nullable();
            $table->string('slug')->nullable();
            $table->string('department_id')->nullable();
            $table->string('directorate_id')->nullable();
            $table->string('location')->nullable();
            $table->string('career_level')->nullable();
            $table->string('employment_type')->nullable();
            $table->longText('job_description')->nullable();
            $table->longText('job_requirements')->nullable();
            $table->longText('how_to_apply')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
