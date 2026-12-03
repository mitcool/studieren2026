<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsSection extends Model
{
    protected $table = 'news_sections';

    protected $guarded = ['id'];

    protected $casts = [
        'settings' => 'array',
    ];

    /** Section types the admin can add, with their labels. */
    public const TYPES = [
        'text'       => 'Text (heading + rich text)',
        'image'      => 'Image',
        'image_text' => 'Image + text',
        'quote'      => 'Quote',
        'video'      => 'Video (YouTube / Vimeo)',
        'gallery'    => 'Image gallery',
        'cta'        => 'Call to action',
    ];

    public function news()
    {
        return $this->belongsTo(News::class, 'news_id');
    }

    /** English column value (News Explorer is English-only). */
    public function t(string $field): ?string
    {
        return $this->{$field . '_en'};
    }

    /** English value stored inside the settings JSON. */
    public function setting(string $key, $default = null)
    {
        $settings = $this->settings ?? [];
        return $settings[$key . '_en'] ?? $settings[$key] ?? $default;
    }

    /** Anchor id used by the table of contents. */
    public function anchor(): string
    {
        return 'news-section-' . $this->id;
    }

    /** Embeddable URL for YouTube / Vimeo links, or null if unsupported. */
    public function embedUrl(): ?string
    {
        $url = $this->settings['url'] ?? '';
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1];
        }
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1';
        }
        return null;
    }

    /** All image files this section owns (for cleanup on delete). */
    public function files(): array
    {
        $files = [];
        if ($this->image) {
            $files[] = $this->image;
        }
        foreach (($this->settings['images'] ?? []) as $img) {
            if (!empty($img['file'])) {
                $files[] = $img['file'];
            }
        }
        return $files;
    }
}
