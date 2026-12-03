<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Texts for the homepage "features" section (heading + 4 cards) below the hero.
 * Order matters: heading first, then title/text pairs per card.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('texts')->where('page', 'homepage-features')->exists()) {
            return;
        }

        $placeholder = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque vel risus justo. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec in nisl eu leo dictum suscipit.';

        $rows = [[
            'text_en' => 'Lorem Ipsum',
            'text_de' => 'Lorem Ipsum',
            'name_en' => 'Features Section Heading(EN)',
            'name_de' => 'Features Section Heading(DE)',
            'page' => 'homepage-features',
            'type' => 'short',
        ]];

        for ($i = 1; $i <= 4; $i++) {
            $rows[] = [
                'text_en' => 'Lorem Ipsum',
                'text_de' => 'Lorem Ipsum',
                'name_en' => "Feature Card {$i} Title(EN)",
                'name_de' => "Feature Card {$i} Title(DE)",
                'page' => 'homepage-features',
                'type' => 'short',
            ];
            $rows[] = [
                'text_en' => $placeholder,
                'text_de' => $placeholder,
                'name_en' => "Feature Card {$i} Text(EN)",
                'name_de' => "Feature Card {$i} Text(DE)",
                'page' => 'homepage-features',
                'type' => 'short',
            ];
        }

        DB::table('texts')->insert($rows);
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'homepage-features')->delete();
    }
};
