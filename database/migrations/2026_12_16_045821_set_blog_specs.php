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
        if (Schema::hasTable('blogs')) {
            Schema::table("blogs", function (Blueprint $table) {
                $table->string("title")->change();
                $table->string("description")->nullable()->change();
                $table->string("category")->nullable()->change();
                $table->string("tag")->nullable()->default('')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('title', 45)->change();
                $table->string('body', 256)->nullable()->change();
                $table->string('category', 255)->nullable(false)->change();
                $table->string('tag')->default(null)->change();
            });
        }
    }
};
