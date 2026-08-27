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
            $table->string('feature_1_title_am')->nullable()->after('feature_1_title');
            $table->text('feature_1_desc_am')->nullable()->after('feature_1_desc');
            $table->string('feature_2_title_am')->nullable()->after('feature_2_title');
            $table->text('feature_2_desc_am')->nullable()->after('feature_2_desc');
            $table->string('feature_3_title_am')->nullable()->after('feature_3_title');
            $table->text('feature_3_desc_am')->nullable()->after('feature_3_desc');
        });
    }

    public function down(): void
    {
        Schema::table('setting_sups', function (Blueprint $table) {
            $table->dropColumn([
                'feature_1_title_am', 'feature_1_desc_am',
                'feature_2_title_am', 'feature_2_desc_am',
                'feature_3_title_am', 'feature_3_desc_am'
            ]);
        });
    }
};
