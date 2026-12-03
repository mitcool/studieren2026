<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * News Explorer: articles are now built from ordered, typed sections
 * (text, image, image + text, quote, video, gallery, call to action).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Legacy single-body content stays readable but is no longer required.
            $table->text('content_en')->nullable()->change();
            $table->text('content_de')->nullable()->change();

            $table->text('lead_en')->nullable()->after('title_de');
            $table->text('lead_de')->nullable()->after('lead_en');
            $table->string('picture_alt_en')->nullable()->after('picture');
            $table->string('picture_alt_de')->nullable()->after('picture_alt_en');

            $table->string('author_name')->nullable();
            $table->string('author_role_en')->nullable();
            $table->string('author_role_de')->nullable();
            $table->text('author_bio_en')->nullable();
            $table->text('author_bio_de')->nullable();
            $table->string('author_picture')->nullable();

            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
        });

        DB::table('news')->update(['published_at' => DB::raw('COALESCE(created_at, NOW())')]);

        Schema::create('news_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('news_id')->index();
            $table->string('type', 30);
            $table->unsignedInteger('position')->default(0);
            $table->string('heading_en')->nullable();
            $table->string('heading_de')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_de')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt_en')->nullable();
            $table->string('image_alt_de')->nullable();
            $table->string('caption_en')->nullable();
            $table->string('caption_de')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_sections');

        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn([
                'lead_en', 'lead_de', 'picture_alt_en', 'picture_alt_de',
                'author_name', 'author_role_en', 'author_role_de',
                'author_bio_en', 'author_bio_de', 'author_picture',
                'is_published', 'published_at',
            ]);
        });
    }
};
