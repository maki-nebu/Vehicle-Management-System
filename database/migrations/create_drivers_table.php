<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(){
        if (!Schema::hasTable('drivers')) {
            Schema::create('drivers', function (Blueprint $table){
                $table->id();
                $table->string('company_name');       // from logged admin
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('phone')->nullable();
                $table->string('license_number')->nullable();
                $table->boolean('available')->default(true);
                $table->timestamps();
            });
        }
    }
    

    

    public function down()
    {
        Schema::dropIfExists('drivers');
    }
};
