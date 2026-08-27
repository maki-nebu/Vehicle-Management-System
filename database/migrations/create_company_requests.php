<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('company_requests')) {
            Schema::create('company_requests', function (Blueprint $table) {
                $table->id();
                $table->string('company_name');
                $table->string('company_email');
                $table->string('company_phone');
                $table->string('company_address');
                $table->string('company_logo');
                $table->string('company_website');
                $table->string('company_description');
                $table->string('password');
                $table->string('admin_name');
                $table->string('auth_photo');
                $table->string('status')->default('Pending');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('company_requests');
    }
};
