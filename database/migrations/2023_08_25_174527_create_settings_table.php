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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->longText('siteTitle')->nullable();
            $table->longText('SiteMoto')->nullable();
            $table->string('logo_transparent')->nullable();
            $table->string('logo_white')->nullable();
            $table->string('logo_footer')->nullable();
            $table->string('favicon')->nullable();
            $table->longText('keywords')->nullable();
            $table->longText('sitedescription')->nullable();
            $table->string('no_livers')->nullable();
            $table->string('no_projects')->nullable();
            $table->string('no_services')->nullable();
            $table->string('no_hours')->nullable();
            $table->string('no_social')->nullable();
            $table->longText('footer_note')->nullable();
            $table->longText('contact_note')->nullable();
            $table->string('about_image')->nullable();
            $table->longText('about_note')->nullable();
            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->longText('objectives')->nullable();
            $table->longText('values')->nullable();
            $table->longText('focuses')->nullable();
            $table->longText('footer_note_am')->nullable();
            $table->longText('contact_note_am')->nullable();
            $table->longText('about_note_am')->nullable();
            $table->longText('vision_am')->nullable();
            $table->longText('mission_am')->nullable();
            $table->longText('objectives_am')->nullable();
            $table->longText('values_am')->nullable();
            $table->longText('focuses_am')->nullable();
            $table->longText('footer_note_or')->nullable();
            $table->longText('contact_note_or')->nullable();
            $table->longText('about_note_or')->nullable();
            $table->longText('vision_or')->nullable();
            $table->longText('mission_or')->nullable();
            $table->longText('objectives_or')->nullable();
            $table->longText('values_or')->nullable();
            $table->longText('focuses_or')->nullable();
            $table->longText('phone')->nullable();
            $table->longText('emailNoReply')->nullable();
            $table->longText('emailInfo')->nullable();
            $table->longText('google_map')->nullable();
            $table->longText('about_us')->nullable();
            $table->longText('facebook')->nullable();
            $table->longText('instagram')->nullable();
            $table->longText('youtube')->nullable();
            $table->longText('telegram')->nullable();
            $table->longText('twitter')->nullable();
            $table->longText('whatsapp')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
