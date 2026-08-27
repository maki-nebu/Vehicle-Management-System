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
        Schema::table('setting_sups', function (Blueprint $table) {
            // Amharic
            $table->text('footer_note_am')->nullable();
            $table->text('contact_note_am')->nullable();
            $table->text('about_note_am')->nullable();
            $table->text('vision_am')->nullable();
            $table->text('mission_am')->nullable();
            $table->text('objectives_am')->nullable();
            $table->text('values_am')->nullable();
            $table->text('focuses_am')->nullable();

            // Oromo
            $table->text('footer_note_or')->nullable();
            $table->text('contact_note_or')->nullable();
            $table->text('about_note_or')->nullable();
            $table->text('vision_or')->nullable();
            $table->text('mission_or')->nullable();
            $table->text('objectives_or')->nullable();
            $table->text('values_or')->nullable();
            $table->text('focuses_or')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn([
                'footer_note_am', 'contact_note_am', 'about_note_am', 'vision_am', 'mission_am', 'objectives_am', 'values_am', 'focuses_am',
                'footer_note_or', 'contact_note_or', 'about_note_or', 'vision_or', 'mission_or', 'objectives_or', 'values_or', 'focuses_or'
            ]);
        });
    }
};
