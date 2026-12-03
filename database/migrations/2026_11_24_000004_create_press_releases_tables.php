<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Press Releases: same structure as News Explorer and Facts Hub (articles built from ordered,
 * typed sections), stored in its own tables. English-only from the start.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('press_release_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 191);
            $table->string('name_de', 191);
        });

        Schema::create('press_releases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->index();
            $table->string('title_en', 191);
            $table->text('lead_en')->nullable();
            $table->string('slug', 191)->unique();
            $table->string('picture', 191);
            $table->string('picture_alt_en')->nullable();
            $table->string('author_name')->nullable();
            $table->string('author_role_en')->nullable();
            $table->text('author_bio_en')->nullable();
            $table->string('author_picture')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('press_release_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('press_release_id')->index();
            $table->string('type', 30);
            $table->unsignedInteger('position')->default(0);
            $table->string('heading_en')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt_en')->nullable();
            $table->string('caption_en')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        // SEO texts for the listing page (editable under Admin → Meta Information).
        if (!DB::table('meta')->where('page', 'press-releases')->exists()) {
            DB::table('meta')->insert([
                'id' => (DB::table('meta')->max('id') ?? 0) + 1,
                'page' => 'press-releases',
                'title' => 'Press Releases | Promotionsberatung.net',
                'title_de' => 'Press Releases | Promotionsberatung.net',
                'keywords' => '',
                'keywords_de' => '',
                'description' => '',
                'description_de' => '',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('meta')->where('page', 'press-releases')->delete();
        Schema::dropIfExists('press_release_sections');
        Schema::dropIfExists('press_releases');
        Schema::dropIfExists('press_release_categories');
    }
};
