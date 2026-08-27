<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('cars')) {
            Schema::create('cars', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('plate_number')->unique();
                $table->string('type');
                $table->integer('fuel_capacity'); // liters
                $table->decimal('fuel_consumption', 5, 2); // km/l
                $table->integer('mileage')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_available')->default(true);
                $table->enum('maintenance_status', ['none', 'scheduled', 'in_progress'])->default('none');
                $table->string('image')->nullable(); // car image
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
