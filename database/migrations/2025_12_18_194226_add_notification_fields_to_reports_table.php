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
            if (!Schema::hasColumn('reports', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('reports', 'super_admin_file')) {
                $table->string('super_admin_file')->nullable()->after('reply');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['admin_id', 'super_admin_file']);
        });
    }
};
