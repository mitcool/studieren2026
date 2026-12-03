<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Texts for the homepage "latest news" section (grey band after the blue
 * highlights). The cards themselves show the 3 latest News Explorer articles.
 * Rows are looked up by name_en, so their order does not matter.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('texts')->where('page', 'homepage-news')->exists()) {
            return;
        }

        $intro = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam et egestas risus, non gravida sem. Cras at congue tortor. Integer at justo quis velit vulputate tristique a vitae lectus.';

        $row = fn (string $name, string $en, string $de) => [
            'text_en' => $en,
            'text_de' => $de,
            'name_en' => "$name(EN)",
            'name_de' => "$name(DE)",
            'page' => 'homepage-news',
            'type' => 'short',
        ];

        DB::table('texts')->insert([
            $row('Latest News Heading', 'Lorem Ipsum', 'Lorem Ipsum'),
            $row('Latest News Intro', $intro, $intro),
            $row('Latest News Button Label', 'Read More', 'Weiterlesen'),
        ]);
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'homepage-news')->delete();
    }
};
