<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Contact page (replaces the contact modal).
 * Texts (page "contact"), in id order: heading, intro, then title/text pairs for the 3 cards.
 * The form labels keep using the existing "footer" texts (Contact Modal ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('texts')->where('page', 'contact')->exists()) {
            $rows = [
                [
                    'text_en' => 'Contact us',
                    'text_de' => 'Kontakt',
                    'name_en' => 'Contact Page Heading(EN)',
                    'name_de' => 'Contact Page Heading(DE)',
                    'page' => 'contact',
                    'type' => 'short',
                ],
                [
                    'text_en' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam et egestas risus, non gravida sem. Cras at congue tortor. Integer at justo quis velit vulputate tristique a vitae lectus.',
                    'text_de' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam et egestas risus, non gravida sem. Cras at congue tortor. Integer at justo quis velit vulputate tristique a vitae lectus.',
                    'name_en' => 'Contact Page Intro(EN)',
                    'name_de' => 'Contact Page Intro(DE)',
                    'page' => 'contact',
                    'type' => 'short',
                ],
            ];

            for ($i = 1; $i <= 3; $i++) {
                $rows[] = [
                    'text_en' => 'Lorem Ipsum',
                    'text_de' => 'Lorem Ipsum',
                    'name_en' => "Contact Card {$i} Title(EN)",
                    'name_de' => "Contact Card {$i} Title(DE)",
                    'page' => 'contact',
                    'type' => 'short',
                ];
                $rows[] = [
                    'text_en' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                    'text_de' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                    'name_en' => "Contact Card {$i} Text(EN)",
                    'name_de' => "Contact Card {$i} Text(DE)",
                    'page' => 'contact',
                    'type' => 'short',
                ];
            }

            DB::table('texts')->insert($rows);
        }

        if (!DB::table('meta')->where('page', 'contact')->exists()) {
            DB::table('meta')->insert([
                'title' => 'Contact Us | Promotionsberatung.net',
                'title_de' => 'Kontakt | Promotionsberatung.net',
                'description' => 'Get in touch with Promotionsberatung.net for a free advisory consultation about your doctoral studies.',
                'description_de' => 'Kontaktieren Sie Promotionsberatung.net für eine kostenlose Beratung zu Ihrer Promotion.',
                'page' => 'contact',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'contact')->delete();
        DB::table('meta')->where('page', 'contact')->delete();
    }
};
