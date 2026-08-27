<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setting_sups', function (Blueprint $table) {
            $table->id();
            
            // Site Identity
            $table->string('siteTitle')->nullable();
            $table->string('SiteMoto')->nullable();
            $table->string('logo_transparent')->nullable();
            $table->string('logo_white')->nullable();
            $table->string('logo_footer')->nullable();
            $table->string('favicon')->nullable();
            
            // SEO & Meta
            $table->text('keywords')->nullable();
            $table->text('sitedescription')->nullable();
            
            // Counters (Optional for Super Admin site, but keeping for structure parity)
            $table->integer('no_technicians')->default(0);
            $table->integer('no_clients')->default(0);
            $table->integer('no_projects')->default(0);
            $table->integer('no_experience')->default(0);
            $table->integer('no_social')->default(0);
            $table->integer('no_vehicles')->default(0);
            $table->integer('no_departments')->default(0);
            $table->integer('no_driver')->default(0);
            $table->integer('no_departmenheads')->default(0);
            $table->integer('no_employees')->default(0);

            // Generic Texts
            $table->text('footer_note')->nullable();
            $table->text('contact_note')->nullable();
            $table->string('about_image')->nullable();
            $table->text('about_note')->nullable();
            
            // Strategic Statements
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('objectives')->nullable();
            $table->text('values')->nullable();
            $table->text('focuses')->nullable();

            // Contact Information
            $table->string('phone')->nullable();
            $table->string('emailNoReply')->nullable();
            $table->string('emailInfo')->nullable();
            $table->text('google_map')->nullable();
            $table->text('about_us')->nullable();
            
            // Social Media
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->string('telegram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('whatsapp')->nullable();
            
            // Colors / Theme
            $table->string('primary_color')->nullable()->default('#1a1a2e');
            $table->string('secondary_color')->nullable()->default('#f59e0b');
            $table->string('header_color')->nullable()->default('#1a1a2e');
            $table->string('footer_color')->nullable()->default('#1a1a2e');
            $table->string('font_color')->nullable()->default('#334155');
            
            // Carousel & Appearance
            $table->string('carousel_bg_1')->nullable();
            $table->string('carousel_img_1')->nullable();
            $table->string('carousel_bg_2')->nullable();
            $table->string('carousel_img_2')->nullable();
            $table->string('fact_bg_image')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('setting_sups');
    }
};
