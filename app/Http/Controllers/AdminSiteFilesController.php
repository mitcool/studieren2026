<?php

namespace App\Http\Controllers;

use App\Models\SiteFile;
use Illuminate\Http\Request;

/**
 * Admin editor for llms.txt (served publicly at /llms.txt by MainController::llmsTxt).
 */
class AdminSiteFilesController extends Controller
{
    private const LLMS = 'llms.txt';

    public function editLlms()
    {
        return view('admin.llms-txt', [
            'content' => SiteFile::contentOf(self::LLMS),
            'updatedAt' => SiteFile::where('name', self::LLMS)->value('updated_at'),
        ]);
    }

    public function saveLlms(Request $request)
    {
        $data = $request->validate(['content' => 'required|string|max:100000']);

        // Store with Unix line endings, as browsers submit textareas with \r\n.
        $content = str_replace("\r\n", "\n", $data['content']);
        SiteFile::updateOrCreate(['name' => self::LLMS], ['content' => rtrim($content)."\n"]);

        return redirect()->route('admin-llms-txt')->with('success_message', 'llms.txt saved successfully');
    }

    public function resetLlms()
    {
        SiteFile::updateOrCreate(['name' => self::LLMS], ['content' => SiteFile::defaultContent(self::LLMS)]);

        return redirect()->route('admin-llms-txt')->with('success_message', 'llms.txt restored to the default content');
    }
}
