<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $columns = [
            'feature_1_title_am' => 'text',
            'feature_2_title_am' => 'text',
            'feature_3_title_am' => 'text',
            'feature_4_title' => 'string',
            'feature_4_desc' => 'text',
            'feature_4_icon' => 'string',
            'feature_4_title_am' => 'text',
        ];

        foreach ($columns as $column => $type) {
            if (!Schema::hasColumn('setting_sups', $column)) {
                Schema::table('setting_sups', function (Blueprint $table) use ($column, $type) {
                    if ($type === 'text') {
                        $table->text($column)->nullable();
                    } else {
                        $table->string($column)->nullable();
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = ['feature_1_title_am', 'feature_2_title_am', 'feature_3_title_am', 
                   'feature_4_title', 'feature_4_desc', 'feature_4_icon', 'feature_4_title_am'];
        
        foreach ($columns as $column) {
            if (Schema::hasColumn('setting_sups', $column)) {
                Schema::table('setting_sups', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
