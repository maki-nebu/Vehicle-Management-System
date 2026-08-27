<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up()
{
    if (!Schema::hasTable('directors')) {
        Schema::create('directors', function (Blueprint $table) {
            $table->id();

            $table->string('director_name');
            $table->string('director_work');
            $table->string('car_name');
            $table->string('plate_number');
            $table->string('car_type');
            $table->string('driver_name');

            $table->enum('status', ['process', 'accepted'])
                  ->default('process');

            $table->timestamps();
        });
    }
}

public function down()
{
    Schema::dropIfExists('directors');
}

};
