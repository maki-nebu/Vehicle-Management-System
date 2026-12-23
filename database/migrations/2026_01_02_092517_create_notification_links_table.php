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
        if (!Schema::hasTable('notification_links')) {
            Schema::create('notification_links', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('notification_id');
                $table->string('action', 100);
                $table->string('receiver_role', 50);
                $table->unsignedBigInteger('vehicle_request_id')->nullable();
                $table->unsignedBigInteger('fuel_request_id')->nullable();
                $table->string('route_name', 150);
                $table->timestamp('created_at')->useCurrent();

                $table->unique(['notification_id', 'receiver_role'], 'notification_role_unique');
                
                // Removed foreign key constraint to avoid errno: 150
                // $table->foreign('notification_id')->references('id')->on('notifications')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_links');
    }
};
