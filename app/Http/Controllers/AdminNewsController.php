<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsSection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Admin CRUD for News Explorer articles and their typed sections.
 */
class AdminNewsController extends Controller
{
    private const IMAGE_RULE = 'image|mimes:jpg,jpeg,png,webp,gif|max:8192';

    public function index()
    {
        $news = News::with('category')->orderByDesc('published_at')->orderByDesc('id')->get();
        return view('admin.news', compact('news'));
    }

    public function create()
    {
        return view('admin.edit-news', [
            'news' => new News(['is_published' => true, 'published_at' => now()]),
            'sections' => $this->sectionsFromOldInput(null) ?? collect([new NewsSection(['type' => 'text'])]),
            'news_categories' => NewsCategory::all(),
        ]);
    }

    public function edit($id)
    {
        $news = News::with('sections')->findOrFail($id);
        $sections = $news->sections;

        // Legacy articles: offer their old single body as a first text section.
        if ($sections->isEmpty() && $news->content_en) {
            $sections = collect([new NewsSection([
                'type' => 'text',
                'body_en' => $news->content_en,
            ])]);
        }

        return view('admin.edit-news', [
            'news' => $news,
            'sections' => $this->sectionsFromOldInput($news) ?? $sections,
            'news_categories' => NewsCategory::all(),
        ]);
    }

    /**
     * After a failed validation, rebuild the submitted sections so the editor
     * shows what the admin had entered (new uploads must be re-selected).
     */
    private function sectionsFromOldInput(?News $news)
    {
        $old = old('sections');
        if (!is_array($old)) {
            return null;
        }
        $existing = $news && $news->exists ? $news->sections->keyBy('id') : collect();

        return collect($old)->map(function ($data, $key) use ($existing) {
            $original = !empty($data['id']) ? $existing->get((int) $data['id']) : null;
            $section = new NewsSection();
            $section->type = $data['type'] ?? 'text';
            foreach (['heading', 'body', 'image_alt', 'caption'] as $field) {
                $section->{$field . '_en'} = $data[$field . '_en'] ?? null;
            }
            $settings = (array) ($data['settings'] ?? []);
            if ($original) {
                $section->id = $original->id;
                $section->exists = true;
                $section->image = $original->image;
                $settings['images'] = $original->settings['images'] ?? [];
            }
            $section->settings = $settings;
            $section->formKey = $key;
            return $section;
        })->values();
    }

    public function store(Request $request)
    {
        $this->validateRequest($request, null);

        $news = DB::transaction(function () use ($request) {
            $news = new News();
            $this->fillNews($news, $request);
            $news->picture = $this->storeImage($request->file('picture'));
            if ($request->hasFile('author_picture')) {
                $news->author_picture = $this->storeImage($request->file('author_picture'));
            }
            $news->save();
            $this->syncSections($news, $request);
            return $news;
        });

        return redirect()->route('edit-single-news', $news->id)
            ->with('success_message', 'News added successfully');
    }

    public function update(Request $request, $id)
    {
        $news = News::with('sections')->findOrFail($id);
        $this->validateRequest($request, $news);

        $oldFiles = $this->filesOf($news);

        DB::transaction(function () use ($request, $news) {
            $this->fillNews($news, $request);
            if ($request->hasFile('picture')) {
                $news->picture = $this->storeImage($request->file('picture'));
            }
            if ($request->hasFile('author_picture')) {
                $news->author_picture = $this->storeImage($request->file('author_picture'));
            } elseif ($request->boolean('remove_author_picture')) {
                $news->author_picture = null;
            }
            // Legacy body has been converted into sections by the editor.
            $news->content_en = null;
            $news->save();
            $this->syncSections($news, $request);
        });

        $news->load('sections');
        $this->deleteFiles(array_diff($oldFiles, $this->filesOf($news)));

        return redirect()->route('edit-single-news', $news->id)
            ->with('success_message', 'News saved successfully');
    }

    public function destroy($id)
    {
        $news = News::with('sections')->findOrFail($id);
        $files = $this->filesOf($news);

        DB::transaction(function () use ($news) {
            NewsSection::where('news_id', $news->id)->delete();
            $news->delete();
        });
        $this->deleteFiles($files);

        return redirect()->route('admin-news')->with('success_message', 'News deleted successfully');
    }

    // ------------------------------------------------------------------

    private function validateRequest(Request $request, ?News $news): void
    {
        $request->validate([
            'title_en' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'category_id' => 'required|exists:news_categories,id',
            'lead_en' => 'nullable|string',
            'picture' => ($news ? 'nullable|' : 'required|') . self::IMAGE_RULE,
            'picture_alt_en' => 'nullable|string|max:191',
            'published_at' => 'nullable|date',
            'author_name' => 'nullable|string|max:191',
            'author_role_en' => 'nullable|string|max:191',
            'author_picture' => 'nullable|' . self::IMAGE_RULE,
            'sections' => 'nullable|array',
            'sections.*.type' => ['required', Rule::in(array_keys(NewsSection::TYPES))],
            'sections.*.image' => 'nullable|' . self::IMAGE_RULE,
            'sections.*.gallery_new' => 'nullable|array',
            'sections.*.gallery_new.*' => self::IMAGE_RULE,
            'sections.*.settings.url' => 'nullable|url|max:500',
            'sections.*.settings.button_url' => 'nullable|string|max:500',
        ], [], [
            'title_en' => 'title',
            'sections.*.image' => 'section image',
            'sections.*.gallery_new.*' => 'gallery image',
            'sections.*.settings.url' => 'video URL',
        ]);
    }

    private function fillNews(News $news, Request $request): void
    {
        // English-only: the legacy *_de columns are left untouched.
        $news->title_en = $request->title_en;
        $news->lead_en = $request->lead_en;
        $news->category_id = $request->category_id;
        $news->picture_alt_en = $request->picture_alt_en;
        $news->author_name = $request->author_name;
        $news->author_role_en = $request->author_role_en;
        $news->author_bio_en = $request->author_bio_en;
        $news->is_published = $request->boolean('is_published');
        $news->published_at = $request->published_at ? Carbon::parse($request->published_at) : ($news->published_at ?? now());

        $news->slug = $this->uniqueSlug($request->slug ?: $request->title_en, $news->id);
    }

    /** Slug unique across both slug columns of all other articles. */
    private function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'news';
        $slug = $base;
        $i = 2;
        while ($this->slugTaken($slug, $ignoreId)) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function slugTaken(string $slug, ?int $ignoreId): bool
    {
        return News::where(function ($q) use ($slug) {
            $q->where('slug', $slug)->orWhere('slug_de', $slug);
        })->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists();
    }

    /**
     * Replace the article's sections with the ones submitted, in submitted order.
     * Existing sections are matched by their id so their images can be kept.
     */
    private function syncSections(News $news, Request $request): void
    {
        $existing = NewsSection::where('news_id', $news->id)->get()->keyBy('id');
        $keptIds = [];
        $position = 0;

        foreach ((array) $request->input('sections', []) as $key => $data) {
            $type = $data['type'] ?? null;
            if (!array_key_exists($type, NewsSection::TYPES)) {
                continue;
            }

            $section = (!empty($data['id']) && $existing->has((int) $data['id']))
                ? $existing->get((int) $data['id'])
                : new NewsSection(['news_id' => $news->id]);

            $section->type = $type;
            $section->position = $position++;
            foreach (['heading', 'body', 'image_alt', 'caption'] as $field) {
                $section->{$field . '_en'} = $data[$field . '_en'] ?? null;
            }

            // Single image (image, image_text)
            $file = $request->file("sections.$key.image");
            if ($file instanceof UploadedFile) {
                $section->image = $this->storeImage($file);
            } elseif (!in_array($type, ['image', 'image_text'])) {
                $section->image = null;
            }

            $settings = array_filter((array) ($data['settings'] ?? []), fn ($v) => $v !== null && $v !== '');

            // CTA links: only web, relative, anchor, mail and phone links.
            if (isset($settings['button_url']) && !preg_match('~^(https?://|/|#|mailto:|tel:)~i', $settings['button_url'])) {
                $settings['button_url'] = 'https://' . ltrim($settings['button_url'], '/');
            }

            // Gallery: kept images (with alt texts) + new uploads
            if ($type === 'gallery') {
                $images = [];
                foreach ((array) ($data['gallery_keep'] ?? []) as $i => $fileName) {
                    if ($this->ownsFile($section, $fileName)) {
                        $images[] = ['file' => $fileName, 'alt' => $data['gallery_alt'][$i] ?? null];
                    }
                }
                foreach ((array) $request->file("sections.$key.gallery_new", []) as $upload) {
                    if ($upload instanceof UploadedFile) {
                        $images[] = ['file' => $this->storeImage($upload), 'alt' => null];
                    }
                }
                $settings['images'] = $images;
            }

            $section->settings = $settings ?: null;
            $section->save();
            $keptIds[] = $section->id;
        }

        NewsSection::where('news_id', $news->id)->whereNotIn('id', $keptIds ?: [0])->delete();
    }

    /** Guard so a form can only "keep" gallery files that already belong to the section. */
    private function ownsFile(NewsSection $section, string $fileName): bool
    {
        return $section->exists && in_array($fileName, $section->files(), true);
    }

    private function filesOf(News $news): array
    {
        $files = array_filter([$news->picture, $news->author_picture]);
        foreach ($news->sections as $section) {
            $files = array_merge($files, $section->files());
        }
        return array_values(array_unique($files));
    }

    private function storeImage(UploadedFile $file): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $fileName = Str::limit($name, 80, '') . '_' . time() . '_' . Str::random(5) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('news'), $fileName);
        return $fileName;
    }

    private function deleteFiles(array $files): void
    {
        foreach ($files as $file) {
            $path = public_path('news') . DIRECTORY_SEPARATOR . basename($file);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
