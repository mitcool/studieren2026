<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Renames the public "Blog" section to "News Explorer":
 * menu labels (header + footer texts) and the localized URLs.
 * Old /blog URLs are 301-redirected in routes/web.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('custom_routes')->where('name_en', 'news')
            ->update(['url_en' => '/news-explorer', 'url_de' => '/news-explorer-de']);

        DB::table('custom_routes')->where('name_en', 'single-news')
            ->update(['url_en' => '/news-explorer/{slug}', 'url_de' => '/news-explorer-de/{slug}']);

        DB::table('texts')->whereIn('page', ['header', 'footer'])->where('text_en', 'BLOG')
            ->update(['text_en' => 'NEWS EXPLORER']);
        DB::table('texts')->whereIn('page', ['header', 'footer'])->where('text_de', 'BLOG')
            ->update(['text_de' => 'NEWS EXPLORER']);
    }

    public function down(): void
    {
        DB::table('custom_routes')->where('name_en', 'news')
            ->update(['url_en' => '/blog', 'url_de' => '/blog-de']);

        DB::table('custom_routes')->where('name_en', 'single-news')
            ->update(['url_en' => '/blog/{slug}', 'url_de' => '/blog-de/{slug}']);

        DB::table('texts')->whereIn('page', ['header', 'footer'])->where('text_en', 'NEWS EXPLORER')
            ->update(['text_en' => 'BLOG']);
        DB::table('texts')->whereIn('page', ['header', 'footer'])->where('text_de', 'NEWS EXPLORER')
            ->update(['text_de' => 'BLOG']);
    }
};
