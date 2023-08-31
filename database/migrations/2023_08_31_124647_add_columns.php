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
        // Schema::table('banners', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('users', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('blog_categories', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('gallery_categories', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('event_categories', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('events', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('galleries', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('departments', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('histories', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('publications', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('publication_categories', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('faqs', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('contacts', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('logs', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('partners', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('directorates', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('services', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

        // Schema::table('head_messages', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });
        // Schema::table('blogs', function(Blueprint $table) {
        //     $table->boolean('status')->default(1);
        // });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
