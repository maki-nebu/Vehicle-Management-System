<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('settings', 'company_name')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('company_name')->nullable()->after('id');
            });
        }
    }

public function down()
{
    Schema::table('settings', function (Blueprint $table) {
        $table->dropColumn('company_name');
    });
}

};
