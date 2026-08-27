<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        if (!Schema::hasTable('employees')) {
            Schema::create('employees', function (Blueprint $table){
                $table->id();
                $table->foreignId('bureau_id')->constrained()->onDelete('cascade');
                $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down(){ Schema::dropIfExists('employees'); }
};
