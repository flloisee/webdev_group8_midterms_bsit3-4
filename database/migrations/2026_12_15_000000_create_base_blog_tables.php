<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->id();
                $table->string('status');
                $table->string('display_name');
            });
        }

        if (! Schema::hasTable('blog_users')) {
            Schema::create('blog_users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->unsignedBigInteger('status')->nullable();
            });
        }

        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 45);
                $table->string('description', 255)->nullable();
                $table->string('body', 256)->nullable();
                $table->date('date')->nullable();
                $table->string('category')->nullable();
                $table->string('tag')->nullable()->default('');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('blog_users');
        Schema::dropIfExists('statuses');
    }
};