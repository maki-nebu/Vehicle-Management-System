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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('department_name')->nullable();
            $table->string('slug')->nullable();
            $table->longText('description')->nullable();
            $table->string('director_name')->nullable();
            $table->string('director_photo')->nullable();
            $table->string('department_photo')->nullable();
            $table->string('vice_director')->nullable();
            $table->string('icon')->nullable();
            $table->string('vice_director_photo')->nullable();
            $table->timestamps();
        });
    }
    
    
    
    
    
    
    
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
