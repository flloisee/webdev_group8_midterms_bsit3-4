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
        /* Schema::table('blogs', function (Blueprint $table) {
            $table->string('category')->nullable(true)->change();
            $table->string('tag')->nullable(true)->change();
        });*/ //Category and tag columns are already created in the base migration.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /* Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('category');
            $table->dropColumn('tag');
        }); */ // The base migration handles removing these columns.
    }
};
