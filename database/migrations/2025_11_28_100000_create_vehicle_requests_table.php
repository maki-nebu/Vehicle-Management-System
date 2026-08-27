<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        if (!Schema::hasTable('vehicle_requests')) {
            Schema::create('vehicle_requests', function (Blueprint $table){
                $table->id();
                $table->foreignId('bureau_id')->constrained()->onDelete('cascade');
                $table->foreignId('employee_id')->constrained()->onDelete('cascade');
                $table->string('purpose');
                $table->dateTime('start_at');
                $table->dateTime('end_at')->nullable();
                $table->enum('status', ['pending','approved','rejected','completed'])->default('pending');
                $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null');
                $table->foreignId('driver_id')->nullable()->constrained()->onDelete('set null');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down(){ Schema::dropIfExists('vehicle_requests'); }
};
