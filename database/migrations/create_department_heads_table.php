<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table){
                $table->id();
                $table->foreignId('bureau_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->timestamps();
            });
        }
    }
    public function down(){ Schema::dropIfExists('departments'); }
};
