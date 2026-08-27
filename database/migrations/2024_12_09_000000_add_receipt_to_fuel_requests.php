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
        Schema::table('fuel_requests', function (Blueprint $table) {
            // Receipt and completion fields
            $table->string('receipt_path')->nullable()->after('approved_date');
            $table->dateTime('fuel_given_date')->nullable()->after('receipt_path');
            $table->dateTime('fuel_actor_accepted_at')->nullable()->after('fuel_given_date');
            $table->unsignedBigInteger('assigned_by')->nullable()->after('fuel_actor_accepted_at');
            $table->decimal('liters_given', 8, 2)->nullable()->after('liters_requested');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_requests', function (Blueprint $table) {
            $table->dropColumn([
                'receipt_path',
                'fuel_given_date',
                'fuel_actor_accepted_at',
                'assigned_by',
                'liters_given'
            ]);
        });
    }
};
