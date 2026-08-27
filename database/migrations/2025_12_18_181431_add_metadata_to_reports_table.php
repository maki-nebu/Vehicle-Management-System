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
        Schema::table('reports', function (Blueprint $table) {
            $table->string('reference_no')->nullable()->after('id');
            $table->string('report_type')->nullable()->after('title');
            $table->json('filters')->nullable()->after('description');
            $table->json('stats')->nullable()->after('filters');
            $table->text('admin_remarks')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['reference_no', 'report_type', 'filters', 'stats', 'admin_remarks']);
        });
    }
};
