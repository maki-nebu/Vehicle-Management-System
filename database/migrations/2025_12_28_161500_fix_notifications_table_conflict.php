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
        // 1. Rename the existing custom notifications table if it exists
        if (Schema::hasTable('notifications')) {
            // Check if it's the custom one (has 'user_type' column) or standard one
            if (Schema::hasColumn('notifications', 'user_type')) {
                Schema::rename('notifications', 'app_notifications');
            } else {
                // If it's already standard (unlikely given the error), we might need to handle it.
                // But specifically for this error, we assume it IS the custom one.
            }
        }
        
        // 2. Create the standard Laravel notifications table
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');

        if (Schema::hasTable('app_notifications')) {
            Schema::rename('app_notifications', 'notifications');
        }
    }
};
