<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the "Accessibility" legal page, mirroring the Imprint page:
 * page body text (editable in Admin > Legal Texts), footer link label,
 * meta title and custom route entry (used by the sitemap).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('texts')->where('page', 'accessibility')->exists()) {
            DB::table('texts')->insert([
                'text_en' => '<h1>Accessibility</h1><p>Accessibility statement (EN) &ndash; please edit this text in the admin panel under Legal Texts.</p>',
                'text_de' => '<h1>Barrierefreiheit</h1><p>Erkl&auml;rung zur Barrierefreiheit (DE) &ndash; bitte im Adminbereich unter Legal Texts bearbeiten.</p>',
                'name_en' => 'Accessibility (EN)',
                'name_de' => 'Accessibility (DE)',
                'page' => 'accessibility',
                'type' => 'long',
            ]);
        }

        if (!DB::table('texts')->where('page', 'footer')->where('name_en', 'ACCESSIBILITY LINK FOOTER(EN)')->exists()) {
            DB::table('texts')->insert([
                'text_en' => 'Accessibility',
                'text_de' => 'Barrierefreiheit',
                'name_en' => 'ACCESSIBILITY LINK FOOTER(EN)',
                'name_de' => 'ACCESSIBILITY LINK FOOTER(DE)',
                'page' => 'footer',
                'type' => 'short',
            ]);
        }

        if (!DB::table('meta')->where('page', 'accessibility')->exists()) {
            DB::table('meta')->insert([
                'title' => 'Accessibility | Promotionsberatung.net',
                'title_de' => 'Barrierefreiheit | Promotionsberatung.net',
                'page' => 'accessibility',
            ]);
        }

        if (Schema::hasTable('custom_routes')
            && !DB::table('custom_routes')->where('name_en', 'accessibility')->exists()) {
            DB::table('custom_routes')->insert([
                'url_en' => '/accessibility',
                'url_de' => '/accessibility-de',
                'name_en' => 'accessibility',
                'name_de' => 'accessibility-de',
                'action' => 'MainController@showAccessibility',
                'type' => 'regular',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('texts')->where('page', 'accessibility')->delete();
        DB::table('texts')->where('page', 'footer')->where('name_en', 'ACCESSIBILITY LINK FOOTER(EN)')->delete();
        DB::table('meta')->where('page', 'accessibility')->delete();
        if (Schema::hasTable('custom_routes')) {
            DB::table('custom_routes')->where('name_en', 'accessibility')->delete();
        }
    }
};
