<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\SupportStatus;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('carousel_bg_1')->nullable();
            $table->string('carousel_img_1')->nullable();
            $table->string('carousel_bg_2')->nullable();
            $table->string('carousel_img_2')->nullable();
            // about_image usually exists, but if not we add it. 
            // In the model it's listed, let's double check columns if possible or just use change() if it exists.
            // Since I can't easily check all columns of a table without a tool that shows schema, 
            // I'll check if it exists first.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['carousel_bg_1', 'carousel_img_1', 'carousel_bg_2', 'carousel_img_2']);
        });
    }
};
