<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admins') && !Schema::hasColumn('admins', 'last_activity_at')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->timestamp('last_activity_at')->nullable()->after('updated_at');
            });
        }

        if (!Schema::hasTable('bureau_inactivity_alerts')) {
            Schema::create('bureau_inactivity_alerts', function (Blueprint $table) {
                $table->id();
                $table->string('company_name')->index();
                $table->timestamp('last_activity_at')->nullable();
                $table->unsignedInteger('days_inactive')->default(0);
                $table->string('status')->default('pending'); // pending, responded, resolved
                $table->timestamp('notified_at')->nullable();
                $table->text('response_reason')->nullable();
                $table->string('responded_by')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bureau_inactivity_alerts');

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'last_activity_at')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropColumn('last_activity_at');
            });
        }
    }
};

