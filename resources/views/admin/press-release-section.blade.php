{{--
    One editable section block in the Press Releases admin.
    Expects: $section (PressReleaseSection), $key (form key, "__KEY__" inside <template>).
--}}
@php
    $type = $section->type;
    $n = "sections[$key]";
    $id = "sec-$key";
    $s = $section->settings ?? [];
@endphp
<div class="pr-block" data-key="{{ $key }}" data-type="{{ $type }}">
    <div class="pr-block-head">
        <span class="pr-block-handle">⋮⋮</span>
        <span class="pr-block-type">{{ \App\Models\PressReleaseSection::TYPES[$type] ?? $type }}</span>
        <div class="pr-block-actions">
            <button type="button" class="btn btn-sm btn-light" data-action="up" title="Move up">↑</button>
            <button type="button" class="btn btn-sm btn-light" data-action="down" title="Move down">↓</button>
            <button type="button" class="btn btn-sm btn-light" data-action="collapse" title="Collapse / expand">–</button>
            <button type="button" class="btn btn-sm btn-outline-danger" data-action="remove" title="Remove section">✕</button>
        </div>
    </div>

    <div class="pr-block-body">
        <input type="hidden" name="{{ $n }}[type]" value="{{ $type }}">
        @if($section->exists)<input type="hidden" name="{{ $n }}[id]" value="{{ $section->id }}">@endif

        {{-- Heading --}}
        @if(in_array($type, ['text', 'image_text', 'gallery', 'cta']))
        <div class="row g-3">
            <div class="col-12">
                <label class="pr-label" for="{{ $id }}-heading_en">Heading @if(in_array($type, ['text','image_text']))<small>– shown in the table of contents</small>@endif</label>
                <input class="form-control" type="text" id="{{ $id }}-heading_en" name="{{ $n }}[heading_en]" value="{{ $section->heading_en }}" maxlength="191">
            </div>
        </div>
        @endif

        {{-- Rich text body --}}
        @if(in_array($type, ['text', 'image_text']))
        <div class="row g-3 mt-1">
            <div class="col-12">
                <label class="pr-label" for="{{ $id }}-body_en">Text</label>
                <textarea class="pr-rich" id="{{ $id }}-body_en" name="{{ $n }}[body_en]" rows="8">{{ $section->body_en }}</textarea>
            </div>
        </div>
        @endif

        {{-- Plain text body (quote / CTA) --}}
        @if(in_array($type, ['quote', 'cta']))
        <div class="row g-3 mt-1">
            <div class="col-12">
                <label class="pr-label" for="{{ $id }}-body_en">{{ $type === 'quote' ? 'Quote' : 'Text' }}</label>
                <textarea class="form-control" id="{{ $id }}-body_en" name="{{ $n }}[body_en]" rows="3" @if($type==='quote') required @endif>{{ $section->body_en }}</textarea>
            </div>
        </div>
        @endif

        {{-- Single image --}}
        @if(in_array($type, ['image', 'image_text']))
        <div class="row g-3 mt-1 align-items-end">
            <div class="col-md-4">
                <label class="pr-label" for="{{ $id }}-image">Image</label>
                @if($section->image)
                    <img src="{{ asset('press-release-images/'.$section->image) }}" class="pr-thumb d-block mb-2" alt="">
                @endif
                <input class="form-control pr-image-input" type="file" id="{{ $id }}-image" name="{{ $n }}[image]" accept="image/png,image/jpeg,image/webp,image/gif" @if(!$section->image) required @endif>
                <small class="text-muted">{{ $section->image ? 'Choose a file to replace the image.' : 'JPG, PNG, WEBP or GIF, max 8 MB.' }}</small>
            </div>
            <div class="col-md-8">
                <label class="pr-label" for="{{ $id }}-image_alt_en">Alt text</label>
                <input class="form-control" type="text" id="{{ $id }}-image_alt_en" name="{{ $n }}[image_alt_en]" value="{{ $section->image_alt_en }}" maxlength="191">
            </div>
        </div>
        @endif

        @if($type === 'image_text')
        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <label class="pr-label" for="{{ $id }}-pos">Image position</label>
                <select class="form-select" id="{{ $id }}-pos" name="{{ $n }}[settings][image_position]">
                    <option value="left" @selected(($s['image_position'] ?? 'left') === 'left')>Left of the text</option>
                    <option value="right" @selected(($s['image_position'] ?? '') === 'right')>Right of the text</option>
                </select>
            </div>
        </div>
        @endif

        {{-- Video --}}
        @if($type === 'video')
        <div class="mt-1">
            <label class="pr-label" for="{{ $id }}-url">YouTube or Vimeo URL</label>
            <input class="form-control" type="url" id="{{ $id }}-url" name="{{ $n }}[settings][url]" value="{{ $s['url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=..." required>
        </div>
        @endif

        {{-- Gallery --}}
        @if($type === 'gallery')
        <div class="mt-3">
            <label class="pr-label">Images</label>
            @if(!empty($s['images']))
            <div class="pr-gallery-admin">
                @foreach($s['images'] as $i => $img)
                <div class="pr-gallery-item">
                    <img src="{{ asset('press-release-images/'.$img['file']) }}" alt="">
                    <label class="small"><input type="checkbox" name="{{ $n }}[gallery_keep][{{ $i }}]" value="{{ $img['file'] }}" checked> keep</label>
                    <input class="form-control form-control-sm" type="text" name="{{ $n }}[gallery_alt][{{ $i }}]" value="{{ $img['alt'] ?? '' }}" placeholder="Alt text">
                </div>
                @endforeach
            </div>
            @endif
            <input class="form-control mt-2" type="file" name="{{ $n }}[gallery_new][]" accept="image/png,image/jpeg,image/webp,image/gif" multiple>
            <small class="text-muted">Select one or more images to add (max 8 MB each). Untick “keep” to remove an image.</small>
        </div>
        @endif

        {{-- Caption / quote author --}}
        @if(in_array($type, ['image', 'image_text', 'quote', 'video', 'gallery']))
        <div class="row g-3 mt-1">
            <div class="col-12">
                <label class="pr-label" for="{{ $id }}-caption_en">{{ $type === 'quote' ? 'Author / source' : 'Caption' }}</label>
                <input class="form-control" type="text" id="{{ $id }}-caption_en" name="{{ $n }}[caption_en]" value="{{ $section->caption_en }}" maxlength="191">
            </div>
        </div>
        @endif

        {{-- CTA button --}}
        @if($type === 'cta')
        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <label class="pr-label" for="{{ $id }}-bl_en">Button label</label>
                <input class="form-control" type="text" id="{{ $id }}-bl_en" name="{{ $n }}[settings][button_label_en]" value="{{ $s['button_label_en'] ?? '' }}">
            </div>
            <div class="col-md-6">
                <label class="pr-label" for="{{ $id }}-burl">Button link</label>
                <input class="form-control" type="text" id="{{ $id }}-burl" name="{{ $n }}[settings][button_url]" value="{{ $s['button_url'] ?? '' }}" placeholder="https://... or /doctoral-programs">
            </div>
        </div>
        @endif
    </div>
</div>
