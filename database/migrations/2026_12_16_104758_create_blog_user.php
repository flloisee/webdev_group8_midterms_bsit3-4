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
        /* Schema::table('blog_users', function (Blueprint $table) {
            $table->id()->autoIncrement()->change();
            $table->string('name')->change();
            $table->string('email')->unique()->change();
            $table->integer('status')->nullable(true)->change();
            $table->integer('blog_id')->nullable(true)->change();
        });

        Schema::table('statuses', function (Blueprint $table) {
            $table->id()->autoIncrement()->change();
            $table->string('status')->change();
        }); */
        // base migration already creates these tables.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::dropIfExists('blog_user'); // base migration already creates these tables.
    }
};
