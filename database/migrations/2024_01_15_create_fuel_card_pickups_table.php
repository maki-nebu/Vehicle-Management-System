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
        Schema::create('fuel_card_pickups', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('submitter_name');
            $table->decimal('card_amount', 10, 2);
            $table->boolean('received_confirmation')->default(false);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->foreignId('director_id')->nullable()->constrained('directors')->onDelete('set null');
            $table->text('director_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_card_pickups');
    }
};
