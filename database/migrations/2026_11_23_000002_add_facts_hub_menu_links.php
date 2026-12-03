<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the "Facts Hub" menu label to the header and footer texts.
 * The templates look these rows up by name_en (not by index), so the
 * existing numbered header/footer texts are not shifted.
 */
return new class extends Migration
{
    private const LINKS = [
        'header' => 'FACTS HUB LINK HEADER',
        'footer' => 'FACTS HUB LINK FOOTER',
    ];

    public function up(): void
    {
        foreach (self::LINKS as $page => $name) {
            if (!DB::table('texts')->where('page', $page)->where('name_en', $name . '(EN)')->exists()) {
                DB::table('texts')->insert([
                    'text_en' => 'FACTS HUB',
                    'text_de' => 'FACTS HUB',
                    'name_en' => $name . '(EN)',
                    'name_de' => $name . '(DE)',
                    'page' => $page,
                    'type' => 'short',
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::LINKS as $page => $name) {
            DB::table('texts')->where('page', $page)->where('name_en', $name . '(EN)')->delete();
        }
    }
};
