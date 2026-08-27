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
            $table->string('feature_1_title')->nullable()->default('Join the Network');
            $table->text('feature_1_desc')->nullable();
            $table->string('feature_1_icon')->nullable(); // For image URL or FontAwesome class
            
            $table->string('feature_2_title')->nullable()->default('Get Approved');
            $table->text('feature_2_desc')->nullable();
            $table->string('feature_2_icon')->nullable();

            $table->string('feature_3_title')->nullable()->default('Full Control');
            $table->text('feature_3_desc')->nullable();
            $table->string('feature_3_icon')->nullable();

            $table->string('welcome_title')->nullable()->default('Vehicle Management System Platform');
            $table->text('welcome_desc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn([
                'feature_1_title', 'feature_1_desc', 'feature_1_icon',
                'feature_2_title', 'feature_2_desc', 'feature_2_icon',
                'feature_3_title', 'feature_3_desc', 'feature_3_icon',
                'welcome_title', 'welcome_desc'
            ]);
        });
    }
};
