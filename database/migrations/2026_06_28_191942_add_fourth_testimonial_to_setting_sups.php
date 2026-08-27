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
            $table->string('feature_4_title')->nullable()->after('feature_3_desc_am');
            $table->text('feature_4_desc')->nullable()->after('feature_4_title');
            $table->string('feature_4_icon')->nullable()->after('feature_4_desc');
            $table->string('feature_4_title_am')->nullable()->after('feature_4_icon');
            $table->text('feature_4_desc_am')->nullable()->after('feature_4_title_am');
        });
    }

    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn([
                'feature_4_title', 'feature_4_desc', 'feature_4_icon',
                'feature_4_title_am', 'feature_4_desc_am'
            ]);
        });
    }
};
