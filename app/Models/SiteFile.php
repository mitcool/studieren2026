<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A plain-text file served at the site root (e.g. llms.txt), editable in the admin panel.
 */
class SiteFile extends Model
{
    protected $table = 'site_files';
    protected $fillable = ['name', 'content'];

    /** Default content shipped with the code, used until an admin saves their own. */
    public static function defaultContent(string $name): string
    {
        $path = resource_path('defaults/'.$name);
        // Normalise line endings: Git on Windows may check the file out with CRLF.
        return is_file($path) ? str_replace("\r\n", "\n", file_get_contents($path)) : '';
    }

    /** Current content: the saved version, or the default if none is saved. */
    public static function contentOf(string $name): string
    {
        $content = static::where('name', $name)->value('content');
        return $content !== null ? $content : static::defaultContent($name);
    }
}
