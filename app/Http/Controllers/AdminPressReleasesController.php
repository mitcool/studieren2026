<?php

namespace App\Http\Controllers;

use App\Models\PressRelease;
use App\Models\PressReleaseCategory;
use App\Models\PressReleaseSection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Admin CRUD for press releases and their typed sections.
 */
class AdminPressReleasesController extends Controller
{
    private const IMAGE_RULE = 'image|mimes:jpg,jpeg,png,webp,gif|max:8192';

    public function index()
    {
        $releases = PressRelease::with('category')->orderByDesc('published_at')->orderByDesc('id')->get();
        return view('admin.press-releases', compact('releases'));
    }

    public function create()
    {
        return view('admin.edit-press-release', [
            'release' => new PressRelease(['is_published' => true, 'published_at' => now()]),
            'sections' => $this->sectionsFromOldInput(null) ?? collect([new PressReleaseSection(['type' => 'text'])]),
            'press_release_categories' => PressReleaseCategory::all(),
        ]);
    }

    public function edit($id)
    {
        $release = PressRelease::with('sections')->findOrFail($id);

        return view('admin.edit-press-release', [
            'release' => $release,
            'sections' => $this->sectionsFromOldInput($release) ?? $release->sections,
            'press_release_categories' => PressReleaseCategory::all(),
        ]);
    }

    /**
     * After a failed validation, rebuild the submitted sections so the editor
     * shows what the admin had entered (new uploads must be re-selected).
     */
    private function sectionsFromOldInput(?PressRelease $release)
    {
        $old = old('sections');
        if (!is_array($old)) {
            return null;
        }
        $existing = $release && $release->exists ? $release->sections->keyBy('id') : collect();

        return collect($old)->map(function ($data, $key) use ($existing) {
            $original = !empty($data['id']) ? $existing->get((int) $data['id']) : null;
            $section = new PressReleaseSection();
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

        $release = DB::transaction(function () use ($request) {
            $release = new PressRelease();
            $this->fillPressRelease($release, $request);
            $release->picture = $this->storeImage($request->file('picture'));
            if ($request->hasFile('author_picture')) {
                $release->author_picture = $this->storeImage($request->file('author_picture'));
            }
            $release->save();
            $this->syncSections($release, $request);
            return $release;
        });

        return redirect()->route('edit-single-press-release', $release->id)
            ->with('success_message', 'Press release added successfully');
    }

    public function update(Request $request, $id)
    {
        $release = PressRelease::with('sections')->findOrFail($id);

        $this->validateRequest($request, $release);

        $oldFiles = $this->filesOf($release);

        DB::transaction(function () use ($request, $release) {
            $this->fillPressRelease($release, $request);
            if ($request->hasFile('picture')) {
                $release->picture = $this->storeImage($request->file('picture'));
            }
            if ($request->hasFile('author_picture')) {
                $release->author_picture = $this->storeImage($request->file('author_picture'));
            } elseif ($request->boolean('remove_author_picture')) {
                $release->author_picture = null;
            }
            $release->save();
            $this->syncSections($release, $request);
        });

        $release->load('sections');
        $this->deleteFiles(array_diff($oldFiles, $this->filesOf($release)));

        return redirect()->route('edit-single-press-release', $release->id)
            ->with('success_message', 'Press release saved successfully');
    }

    public function destroy($id)
    {
        $release = PressRelease::with('sections')->findOrFail($id);

        $files = $this->filesOf($release);

        DB::transaction(function () use ($release) {
            PressReleaseSection::where('press_release_id', $release->id)->delete();
            $release->delete();
        });
        $this->deleteFiles($files);

        return redirect()->route('admin-press-releases')->with('success_message', 'Press release deleted successfully');
    }

    // ------------------------------------------------------------------

    private function validateRequest(Request $request, ?PressRelease $release): void
    {
        $request->validate([
            'title_en' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'category_id' => 'required|exists:press_release_categories,id',
            'lead_en' => 'nullable|string',
            'picture' => ($release ? 'nullable|' : 'required|') . self::IMAGE_RULE,
            'picture_alt_en' => 'nullable|string|max:191',
            'published_at' => 'nullable|date',
            'author_name' => 'nullable|string|max:191',
            'author_role_en' => 'nullable|string|max:191',
            'author_picture' => 'nullable|' . self::IMAGE_RULE,
            'sections' => 'nullable|array',
            'sections.*.type' => ['required', Rule::in(array_keys(PressReleaseSection::TYPES))],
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

    private function fillPressRelease(PressRelease $release, Request $request): void
    {
        $release->title_en = $request->title_en;
        $release->lead_en = $request->lead_en;
        $release->category_id = $request->category_id;
        $release->picture_alt_en = $request->picture_alt_en;
        $release->author_name = $request->author_name;
        $release->author_role_en = $request->author_role_en;
        $release->author_bio_en = $request->author_bio_en;
        $release->is_published = $request->boolean('is_published');
        $release->published_at = $request->published_at ? Carbon::parse($request->published_at) : ($release->published_at ?? now());

        $release->slug = $this->uniqueSlug($request->slug ?: $request->title_en, $release->id);
    }

    /** Slug unique across all other press releases. */
    private function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'press-release';
        $slug = $base;
        $i = 2;
        while ($this->slugTaken($slug, $ignoreId)) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function slugTaken(string $slug, ?int $ignoreId): bool
    {
        return PressRelease::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists();
    }

    /**
     * Replace the article's sections with the ones submitted, in submitted order.
     * Existing sections are matched by their id so their images can be kept.
     */
    private function syncSections(PressRelease $release, Request $request): void
    {
        $existing = PressReleaseSection::where('press_release_id', $release->id)->get()->keyBy('id');
        $keptIds = [];
        $position = 0;

        foreach ((array) $request->input('sections', []) as $key => $data) {
            $type = $data['type'] ?? null;
            if (!array_key_exists($type, PressReleaseSection::TYPES)) {
                continue;
            }

            $section = (!empty($data['id']) && $existing->has((int) $data['id']))
                ? $existing->get((int) $data['id'])
                : new PressReleaseSection(['press_release_id' => $release->id]);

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

        PressReleaseSection::where('press_release_id', $release->id)->whereNotIn('id', $keptIds ?: [0])->delete();
    }

    /** Guard so a form can only "keep" gallery files that already belong to the section. */
    private function ownsFile(PressReleaseSection $section, string $fileName): bool
    {
        return $section->exists && in_array($fileName, $section->files(), true);
    }

    private function filesOf(PressRelease $release): array
    {
        $files = array_filter([$release->picture, $release->author_picture]);
        foreach ($release->sections as $section) {
            $files = array_merge($files, $section->files());
        }
        return array_values(array_unique($files));
    }

    private function storeImage(UploadedFile $file): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $fileName = Str::limit($name, 80, '') . '_' . time() . '_' . Str::random(5) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('press-release-images'), $fileName);
        return $fileName;
    }

    private function deleteFiles(array $files): void
    {
        foreach ($files as $file) {
            $path = public_path('press-release-images') . DIRECTORY_SEPARATOR . basename($file);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
