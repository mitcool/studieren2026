<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Texts for the homepage "about" section (white band between the features
 * and the blue highlights): heading, body text, button label and button link.
 * Blank lines in the body text start a new paragraph.
 * Rows are looked up by name_en, so their order does not matter.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('texts')->where('page', 'homepage-about')->exists()) {
            return;
        }

        $body = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque vel risus justo. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec in nisl eu leo dictum suscipit. Nunc vehicula ullamcorper nisl, sit amet tristique quam. Vivamus convallis eleifend eros in lacinia. Nullam condimentum, nunc at accumsan tempor, dui odio bibendum metus, tristique congue tortor mauris at orci. Mauris faucibus sapien quam. Maecenas nibh libero, volutpat id ex vitae, cursus efficitur nisl. Etiam facilisis odio nec tincidunt laoreet. Ut id nibh eget nulla finibus tincidunt. Pellentesque ullamcorper in metus quis porttitor. Duis eros ante, dictum id finibus sit amet, vestibulum at ligula. Nam quis orci justo.\n\n"
            . 'Donec egestas varius urna, eget tincidunt sem. Cras in tellus a odio accumsan mattis. Nunc ligula est, pellentesque eget sagittis at, posuere at purus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut vel nulla neque. Etiam non dictum lorem, ut cursus ipsum. Donec egestas leo sed hendrerit sagittis. Praesent sit amet tortor vestibulum, vestibulum nunc facilisis, commodo ex. Nunc varius, dolor ac mollis sodales, odio.';

        $row = fn (string $name, string $en, string $de) => [
            'text_en' => $en,
            'text_de' => $de,
            'name_en' => "$name(EN)",
            'name_de' => "$name(DE)",
            'page' => 'homepage-about',
            'type' => 'long',
        ];

        DB::table('texts')->insert([
            $row('About Section Heading', 'Lorem Ipsum', 'Lorem Ipsum'),
            $row('About Section Text', $body, $body),
            $row('About Section Button Label', 'Learn More', 'Mehr erfahren'),
            $row('About Section Button Link', '/doctoral-programs', '/doctoral-programs'),
        ]);
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'homepage-about')->delete();
    }
};
