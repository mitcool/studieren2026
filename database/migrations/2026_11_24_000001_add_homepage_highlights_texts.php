<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Texts for the homepage "highlights" section (blue band below the features):
 * a heading plus 3 items, each with title, text, button label and button link.
 * Rows are looked up by name_en, so their order does not matter.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('texts')->where('page', 'homepage-highlights')->exists()) {
            return;
        }

        $placeholder = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque vel risus justo. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec in nisl eu leo dictum suscipit. Nunc vehicula ullamcorper nisl, sit amet tristique quam. Vivamus convallis eleifend eros in lacinia. Nullam condimentum, nunc at accumsan tempor, dui odio bibendum metus, tristique congue tortor mauris at orci. Mauris faucibus sapien quam. Maecenas nibh libero, volutpat id ex vitae, cursus efficitur nisl. Etiam facilisis odio nec tincidunt laoreet. Ut id nibh eget nulla finibus tincidunt. Pellentesque ullamcorper in metus quis porttitor. Duis eros ante, dictum id finibus sit amet, vestibulum at ligula. Nam quis orci justo.';
        $links = [1 => '/doctoral-programs', 2 => '/calculator', 3 => '/professorship'];

        $row = fn (string $name, string $en, string $de) => [
            'text_en' => $en,
            'text_de' => $de,
            'name_en' => "$name(EN)",
            'name_de' => "$name(DE)",
            'page' => 'homepage-highlights',
            'type' => 'short',
        ];

        $rows = [$row('Highlights Section Heading', 'Lorem Ipsum', 'Lorem Ipsum')];
        foreach ($links as $i => $link) {
            $rows[] = $row("Highlight {$i} Title", 'Lorem Ipsum', 'Lorem Ipsum');
            $rows[] = $row("Highlight {$i} Text", $placeholder, $placeholder);
            $rows[] = $row("Highlight {$i} Button Label", 'Learn More', 'Mehr erfahren');
            $rows[] = $row("Highlight {$i} Button Link", $link, $link);
        }

        DB::table('texts')->insert($rows);
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'homepage-highlights')->delete();
    }
};
