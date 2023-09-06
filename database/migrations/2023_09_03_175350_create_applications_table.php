<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('vacancy_id');
            $table->string('full_name')->nullable();
            $table->string('gender')->nullable();
            $table->string('field_of_study')->nullable();
            $table->string('educational_level')->nullable();
            $table->longText('experience')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('age')->nullable();
            $table->string('year_of_graduation')->nullable();
            $table->string('cv')->nullable();
            $table->string('attachments')->nullable();
            $table->longText('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
