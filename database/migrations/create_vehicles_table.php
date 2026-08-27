<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        if (!Schema::hasTable('vehicles')) {
            Schema::create('vehicles', function (Blueprint $table){
                $table->id();
                $table->foreignId('bureau_id')->constrained()->onDelete('cascade');
                $table->string('plate')->unique();
                $table->string('make')->nullable();
                $table->string('model')->nullable();
                $table->string('status')->default('available'); // available, assigned, maintenance
                $table->integer('fuel_level')->nullable(); // percent
                $table->timestamps();
            });
        }
    }
    public function down(){ Schema::dropIfExists('vehicles'); }
};
