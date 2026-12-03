<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class News extends Model
{
    protected $table = 'news';

    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->hasOne('App\Models\NewsCategory', 'id', 'category_id');
    }

    public function sections()
    {
        return $this->hasMany(NewsSection::class, 'news_id')->orderBy('position');
    }

    /** Only articles that are published and whose publish date has passed. */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * News Explorer is English-only: always the English column.
     * (The *_de columns are kept for legacy data but no longer shown or edited.)
     */
    public function t(string $field): ?string
    {
        return $this->{$field . '_en'};
    }

    public function url(): string
    {
        return route('single-news', $this->slug);
    }

    public function publishedDate(): Carbon
    {
        return Carbon::parse($this->published_at ?? $this->created_at);
    }

    public function formatted_date()
    {
        return $this->publishedDate()->format('d M Y');
    }

    /** Show an "Updated on" date only when it is at least a day after publishing. */
    public function wasUpdatedAfterPublishing(): bool
    {
        return $this->updated_at && Carbon::parse($this->updated_at)->gt($this->publishedDate()->copy()->addDay());
    }

    public function excerpt(int $limit = 170): string
    {
        $source = $this->t('lead');
        if (!$source) {
            $first = $this->sections->first(fn ($s) => in_array($s->type, ['text', 'image_text']) && $s->t('body'));
            $source = $first ? $first->t('body') : $this->t('content');
        }
        return Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $source)))), $limit);
    }

    /** Estimated reading time in minutes (200 words/minute). */
    public function readingTime(): int
    {
        $text = $this->t('lead') . ' ' . $this->t('content');
        foreach ($this->sections as $section) {
            $text .= ' ' . $section->t('heading') . ' ' . $section->t('body');
        }
        $words = str_word_count(strip_tags($text));
        return max(1, (int) ceil($words / 200));
    }

    /** Sections with a heading become table-of-contents entries. */
    public function tableOfContents()
    {
        return $this->sections->filter(fn ($s) => in_array($s->type, ['text', 'image_text']) && $s->t('heading'));
    }

    public function hasAuthor(): bool
    {
        return (bool) $this->author_name;
    }
}
