<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->boolean('overdue_notified')->default(false)->after('trip_end_time');
        });

        Schema::table('employee_requests', function (Blueprint $table) {
            $table->boolean('overdue_notified')->default(false)->after('trip_end_time');
        });
    }

    public function down()
    {
        Schema::table('vehicle_requests', function (Blueprint $table) {
            $table->dropColumn('overdue_notified');
        });

        Schema::table('employee_requests', function (Blueprint $table) {
            $table->dropColumn('overdue_notified');
        });
    }
};
