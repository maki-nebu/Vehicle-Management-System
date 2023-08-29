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
        Schema::create('head_messages', function (Blueprint $table) {
            $table->id();
            $table->longText('full_name')->nullable();
            $table->longText('full_name_am')->nullable();
            $table->longText('full_name_or')->nullable();
            $table->longText('message')->nullable();
            $table->longText('message_am')->nullable();
            $table->longText('message_or')->nullable();
            $table->longText('intro')->nullable();
            $table->longText('intro_am')->nullable();
            $table->longText('intro_or')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('head_messages');
    }
};
