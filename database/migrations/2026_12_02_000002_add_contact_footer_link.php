<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the "Contact" footer menu label. The footer looks this row up by
 * name_en (not by index), so the existing numbered footer texts are not shifted.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('texts')->where('page', 'footer')->where('name_en', 'CONTACT LINK FOOTER(EN)')->exists()) {
            DB::table('texts')->insert([
                'text_en' => 'CONTACT',
                'text_de' => 'KONTAKT',
                'name_en' => 'CONTACT LINK FOOTER(EN)',
                'name_de' => 'CONTACT LINK FOOTER(DE)',
                'page' => 'footer',
                'type' => 'short',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'footer')->where('name_en', 'CONTACT LINK FOOTER(EN)')->delete();
    }
};
