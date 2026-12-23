<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'feature_1_desc_am' => 'text',
            'feature_2_desc_am' => 'text',
            'feature_3_desc_am' => 'text',
            'feature_4_desc_am' => 'text',
        ];

        foreach ($columns as $column => $type) {
            if (!Schema::hasColumn('setting_sups', $column)) {
                Schema::table('setting_sups', function (Blueprint $table) use ($column) {
                    $table->text($column)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        $columns = ['feature_1_desc_am', 'feature_2_desc_am', 'feature_3_desc_am', 'feature_4_desc_am'];
        
        foreach ($columns as $column) {
            if (Schema::hasColumn('setting_sups', $column)) {
                Schema::table('setting_sups', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
