<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Plain-text files served at the site root whose content is edited in the admin panel
 * (currently only llms.txt). The default content lives in resources/defaults/.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_files', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->unique();
            $table->longText('content');
            $table->timestamps();
        });

        DB::table('site_files')->insert([
            'name' => 'llms.txt',
            'content' => file_get_contents(resource_path('defaults/llms.txt')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_files');
    }
};
