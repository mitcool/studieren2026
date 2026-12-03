<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the "Contact" header menu label. The header looks this row up by
 * name_en (not by index), so the existing numbered header texts are not shifted.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('texts')->where('page', 'header')->where('name_en', 'CONTACT LINK HEADER(EN)')->exists()) {
            DB::table('texts')->insert([
                'text_en' => 'CONTACT',
                'text_de' => 'KONTAKT',
                'name_en' => 'CONTACT LINK HEADER(EN)',
                'name_de' => 'CONTACT LINK HEADER(DE)',
                'page' => 'header',
                'type' => 'short',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'header')->where('name_en', 'CONTACT LINK HEADER(EN)')->delete();
    }
};
