
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('vehicle_requests') && !Schema::hasColumn('vehicle_requests', 'department_head_id')) {
            Schema::table('vehicle_requests', function (Blueprint $table) {
                $table->foreignId('department_head_id')->nullable()->constrained('department_head')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('vehicle_requests') && Schema::hasColumn('vehicle_requests', 'department_head_id')) {
            Schema::table('vehicle_requests', function (Blueprint $table) {
                $table->dropForeign(['department_head_id']);
                $table->dropColumn('department_head_id');
            });
        }
    }
};
