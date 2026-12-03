@extends('admin.dashboard')

@php
    $isNew = !$release->exists;
    $types = \App\Models\PressReleaseSection::TYPES;
    $publishedAt = old('published_at', optional($release->published_at)->format('Y-m-d\TH:i'));
@endphp

@section('admin-css')
<style>
.pr-editor { max-width: 1200px; margin: 0 auto; padding: 16px; }
.pr-editor h2 { font-weight: bold; margin: 0; }
.pr-card-box { background: #fff; border: 1px solid #e3e3e3; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
.pr-card-box > h4 { font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: .04em; color: #555; margin-bottom: 16px; }
.pr-label { display: block; font-weight: bold; font-size: 14px; margin-bottom: 4px; }
.pr-label small { font-weight: normal; color: #888; }
.pr-thumb { max-width: 100%; max-height: 140px; border-radius: 6px; border: 1px solid #ddd; }
.pr-block { border: 1px solid #d5dbe3; border-radius: 8px; margin-bottom: 14px; background: #fff; }
.pr-block-head { display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: #f3f6fa; border-bottom: 1px solid #d5dbe3; border-radius: 8px 8px 0 0; }
.pr-block-handle { color: #aaa; }
.pr-block-type { font-weight: bold; font-size: 14px; flex: 1; }
.pr-block-actions { display: flex; gap: 4px; }
.pr-block-body { padding: 16px; }
.pr-block.collapsed .pr-block-body { display: none; }
.pr-add-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 16px; border: 2px dashed #c9d3df; border-radius: 8px; }
.pr-add-bar span { font-weight: bold; margin-right: 6px; }
.pr-gallery-admin { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
.pr-gallery-item { border: 1px solid #e3e3e3; border-radius: 6px; padding: 6px; }
.pr-gallery-item img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border-radius: 4px; }
.pr-sticky-save { position: sticky; bottom: 0; background: rgba(255,255,255,.95); border-top: 1px solid #e3e3e3; padding: 12px 0; margin-top: 10px; z-index: 10; display: flex; gap: 10px; justify-content: flex-end; align-items: center; }
.pr-empty-sections { color: #888; padding: 10px 0 16px; }
</style>
@endsection

@section('admin-content')
<div class="pr-editor">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2>{{ $isNew ? 'Add press release' : 'Edit press release' }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin-press-releases') }}" class="btn btn-outline-secondary">← All press releases</a>
            @unless($isNew)
                <a href="{{ route('single-press-release', $release->slug) }}" target="_blank" class="btn btn-outline-primary">View on site</a>
            @endunless
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-warning mt-3">Nothing was saved. Fix the errors above, then choose any new images again (browsers can't keep selected files after a reload).</div>
    @endif

    <form id="pr-form" action="{{ $isNew ? route('create-press-release') : route('edit-press-release', $release->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ===== Article ===== --}}
        <div class="pr-card-box">
            <h4>Article</h4>
            <div class="row g-3">
                <div class="col-12">
                    <label class="pr-label" for="title_en">Title *</label>
                    <input class="form-control" type="text" id="title_en" name="title_en" value="{{ old('title_en', $release->title_en) }}" maxlength="191" required>
                </div>
                <div class="col-12">
                    <label class="pr-label" for="lead_en">Intro / lead paragraph <small>– also used as the teaser on the Press Releases page</small></label>
                    <textarea class="form-control" id="lead_en" name="lead_en" rows="3">{{ old('lead_en', $release->lead_en) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="pr-label" for="category_id">Category *</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        @foreach($press_release_categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $release->category_id) == $category->id)>{{ $category->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="pr-label" for="slug">URL slug <small>– optional, generated from title</small></label>
                    <input class="form-control" type="text" id="slug" name="slug" value="{{ old('slug', $release->slug) }}" placeholder="auto">
                </div>
            </div>
        </div>

        {{-- ===== Cover image ===== --}}
        <div class="pr-card-box">
            <h4>Cover image</h4>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    @if($release->picture)<img src="{{ asset('press-release-images/'.$release->picture) }}" class="pr-thumb d-block mb-2" alt="">@endif
                    <label class="pr-label" for="picture">{{ $release->picture ? 'Replace image' : 'Image *' }}</label>
                    <input class="form-control" type="file" id="picture" name="picture" accept="image/png,image/jpeg,image/webp,image/gif" @if($isNew) required @endif>
                </div>
                <div class="col-md-8">
                    <label class="pr-label" for="picture_alt_en">Alt text</label>
                    <input class="form-control" type="text" id="picture_alt_en" name="picture_alt_en" value="{{ old('picture_alt_en', $release->picture_alt_en) }}" maxlength="191">
                </div>
            </div>
        </div>

        {{-- ===== Sections ===== --}}
        <div class="pr-card-box">
            <h4>Content sections</h4>
            <p class="text-muted small">Build the article from sections. Use ↑ ↓ to reorder. Sections with a heading (Text, Image + text) appear in the table of contents.</p>

            <div id="pr-sections">
                @foreach($sections as $i => $section)
                    @include('admin.press-release-section', [
                        'section' => $section,
                        'key' => $section->formKey ?? ($section->exists ? 's'.$section->id : 'n'.$i),
                    ])
                @endforeach
            </div>
            <p class="pr-empty-sections" id="pr-empty" @if($sections->isNotEmpty()) hidden @endif>No sections yet. Add one below.</p>

            <div class="pr-add-bar">
                <span>+ Add section:</span>
                @foreach($types as $type => $label)
                    <button type="button" class="btn btn-sm btn-outline-primary" data-add="{{ $type }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        {{-- ===== Author ===== --}}
        <div class="pr-card-box">
            <h4>Author box <small class="text-muted text-lowercase fw-normal">(optional, shown below the article)</small></h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="pr-label" for="author_name">Name</label>
                    <input class="form-control" type="text" id="author_name" name="author_name" value="{{ old('author_name', $release->author_name) }}" placeholder="e.g. Prof. Dr. Jane Doe">
                </div>
                <div class="col-md-8">
                    <label class="pr-label" for="author_role_en">Role</label>
                    <input class="form-control" type="text" id="author_role_en" name="author_role_en" value="{{ old('author_role_en', $release->author_role_en) }}">
                </div>
                <div class="col-md-6">
                    <label class="pr-label" for="author_bio_en">Short bio</label>
                    <textarea class="form-control" id="author_bio_en" name="author_bio_en" rows="3">{{ old('author_bio_en', $release->author_bio_en) }}</textarea>
                </div>
                <div class="col-md-6">
                    @if($release->author_picture)
                        <img src="{{ asset('press-release-images/'.$release->author_picture) }}" class="pr-thumb d-block mb-2" alt="">
                        <label class="small mb-2"><input type="checkbox" name="remove_author_picture" value="1"> Remove photo</label>
                    @endif
                    <label class="pr-label" for="author_picture">Photo</label>
                    <input class="form-control" type="file" id="author_picture" name="author_picture" accept="image/png,image/jpeg,image/webp,image/gif">
                </div>
            </div>
        </div>

        {{-- ===== Publishing ===== --}}
        <div class="pr-card-box">
            <h4>Publishing</h4>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="pr-label" for="published_at">Publish date</label>
                    <input class="form-control" type="datetime-local" id="published_at" name="published_at" value="{{ $publishedAt }}">
                    <small class="text-muted">A future date schedules the article.</small>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch mb-4">
                        <input type="hidden" name="is_published" value="0">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" @checked(old('is_published', $release->is_published ?? true))>
                        <label class="form-check-label fw-bold" for="is_published">Published (visible on the site)</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="pr-sticky-save">
            <button type="submit" class="btn btn-primary btn-lg">{{ $isNew ? 'Create press release' : 'Save changes' }}</button>
        </div>
    </form>

    @unless($isNew)
    <form action="{{ route('delete-press-release', $release->id) }}" method="POST" class="text-end mt-4"
          onsubmit="return confirm('Delete this press release and all its images? This cannot be undone.');">
        @csrf
        <button class="btn btn-outline-danger">Delete press release</button>
    </form>
    @endunless
</div>

{{-- Blank section templates used by "Add section" --}}
@foreach($types as $type => $label)
<template id="pr-tpl-{{ $type }}">
    @include('admin.press-release-section', ['section' => new \App\Models\PressReleaseSection(['type' => $type]), 'key' => '__KEY__'])
</template>
@endforeach
@endsection

@section('admin-scripts')
<script>
(function () {
    const container = document.getElementById('pr-sections');
    const empty = document.getElementById('pr-empty');
    let counter = 0;

    const richOf = block => Array.from(block.querySelectorAll('textarea.pr-rich'));

    function initEditors(block) {
        richOf(block).forEach(t => {
            if (!CKEDITOR.instances[t.id]) CKEDITOR.replace(t.id, { height: 220 });
        });
    }
    // CKEditor iframes break when moved in the DOM: save + destroy before moving, re-create after.
    function destroyEditors(block) {
        richOf(block).forEach(t => {
            const ed = CKEDITOR.instances[t.id];
            if (ed) { ed.updateElement(); ed.destroy(); }
        });
    }
    function refreshEmpty() { empty.hidden = container.children.length > 0; }

    container.querySelectorAll('.pr-block').forEach(initEditors);

    document.querySelectorAll('[data-add]').forEach(btn => btn.addEventListener('click', () => {
        const key = 'n' + Date.now() + (counter++);
        const html = document.getElementById('pr-tpl-' + btn.dataset.add).innerHTML.replaceAll('__KEY__', key);
        const wrap = document.createElement('div');
        wrap.innerHTML = html.trim();
        const block = wrap.firstElementChild;
        container.appendChild(block);
        initEditors(block);
        refreshEmpty();
        block.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }));

    container.addEventListener('click', e => {
        const btn = e.target.closest('[data-action]');
        if (!btn) return;
        const block = btn.closest('.pr-block');
        switch (btn.dataset.action) {
            case 'up': {
                const prev = block.previousElementSibling;
                if (!prev) return;
                destroyEditors(block); destroyEditors(prev);
                container.insertBefore(block, prev);
                initEditors(block); initEditors(prev);
                break;
            }
            case 'down': {
                const next = block.nextElementSibling;
                if (!next) return;
                destroyEditors(block); destroyEditors(next);
                container.insertBefore(next, block);
                initEditors(block); initEditors(next);
                break;
            }
            case 'collapse':
                block.classList.toggle('collapsed');
                btn.textContent = block.classList.contains('collapsed') ? '+' : '–';
                break;
            case 'remove':
                if (!confirm('Remove this section?')) return;
                destroyEditors(block);
                block.remove();
                refreshEmpty();
                break;
        }
    });

    // Expand collapsed sections that contain an invalid required field.
    document.getElementById('pr-form').addEventListener('invalid', e => {
        const block = e.target.closest('.pr-block.collapsed');
        if (block) block.classList.remove('collapsed');
    }, true);

    // Client-side image type/size check (server validates too).
    document.getElementById('pr-form').addEventListener('change', e => {
        if (e.target.type !== 'file') return;
        for (const f of e.target.files) {
            if (!/\.(jpe?g|png|webp|gif)$/i.test(f.name) || f.size > 8 * 1024 * 1024) {
                alert('"' + f.name + '" is not allowed. Use JPG, PNG, WEBP or GIF up to 8 MB.');
                e.target.value = '';
                return;
            }
        }
    });
})();
</script>
@endsection
