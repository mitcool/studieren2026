<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * News Explorer is English-only: the German title/slug are no longer
 * entered in the admin, so they must be allowed to stay empty.
 * Existing German data is kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('title_de', 191)->nullable()->change();
            $table->string('slug_de', 191)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('title_de', 191)->nullable(false)->default('')->change();
            $table->string('slug_de', 191)->nullable(false)->default('')->change();
        });
    }
};
