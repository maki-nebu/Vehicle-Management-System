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
        if (!Schema::hasColumn('complaints', 'company_name')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->string('company_name')->nullable()->after('priority');
            });
        }

        // Backfill data from complainers
        $complaints = DB::table('complaints')->get();
        foreach ($complaints as $complaint) {
            $tableName = '';
            switch ($complaint->complainer_type) {
                case 'App\Models\Employee':
                    $tableName = 'employees';
                    break;
                case 'App\Models\DepartmentHead':
                    $tableName = 'department_head'; // Fixed table name
                    break;
                case 'App\Models\Driver':
                    $tableName = 'drivers';
                    break;
                case 'App\Models\FuelActor':
                    $tableName = 'fuel_actors';
                    break;
                case 'App\Models\Admin':
                    $tableName = 'admins';
                    break;
            }

            if ($tableName && Schema::hasTable($tableName)) {
                $company = DB::table($tableName)->where('id', $complaint->complainer_id)->value('company_name');
                if ($company) {
                    DB::table('complaints')->where('id', $complaint->id)->update(['company_name' => $company]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('complaints', 'company_name')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->dropColumn('company_name');
            });
        }
    }
};
