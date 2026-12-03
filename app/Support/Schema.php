<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Builds schema.org JSON-LD for the public pages.
 *
 * The layout always outputs the Organization and WebSite nodes; each page
 * pushes its own nodes (WebPage, BreadcrumbList, Article, ...) onto the
 * "schema" stack. Nodes link to each other through their "@id".
 */
class Schema
{
    public const NAME = 'Promotionsberatung.net';

    public static function id(string $fragment): string
    {
        return url('/') . '/#' . $fragment;
    }

    /** Language of the bilingual (session-switched) pages. */
    public static function locale(): string
    {
        return Session::get('locale') == 'de' ? 'de' : 'en';
    }

    public static function organization(): array
    {
        return [
            '@type' => 'Organization',
            '@id' => self::id('organization'),
            'name' => self::NAME,
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
            ],
        ];
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => self::id('website'),
            'name' => self::NAME,
            'url' => url('/'),
            'publisher' => ['@id' => self::id('organization')],
            'inLanguage' => ['en', 'de'],
        ];
    }

    /**
     * The page itself. $type can be any WebPage subtype
     * (CollectionPage, FAQPage, AboutPage, ...).
     */
    public static function webPage(?string $name, ?string $description = null, string $type = 'WebPage', array $extra = [], ?string $language = null): array
    {
        $url = url()->current();

        return array_merge([
            '@type' => $type,
            '@id' => $url . '#webpage',
            'url' => $url,
            'name' => self::clean($name),
            'description' => self::clean($description),
            'isPartOf' => ['@id' => self::id('website')],
            'inLanguage' => $language ?? self::locale(),
            'breadcrumb' => ['@id' => $url . '#breadcrumb'],
        ], $extra);
    }

    /**
     * @param array<string, string|null> $trail name => url, after "Home". The last entry is the current page.
     */
    public static function breadcrumbs(array $trail): array
    {
        $items = [['name' => 'Home', 'url' => route('welcome')]];
        foreach ($trail as $name => $url) {
            $items[] = ['name' => $name, 'url' => $url ?? url()->current()];
        }

        return [
            '@type' => 'BreadcrumbList',
            '@id' => url()->current() . '#breadcrumb',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => self::clean($item['name']),
                'item' => $item['url'],
            ])->all(),
        ];
    }

    /**
     * Article for a News / Fact / PressRelease model (they share the same API).
     *
     * @param string $imageDir public folder the model's pictures live in
     */
    public static function article($model, string $type, string $imageDir): array
    {
        $url = $model->url();

        $author = $model->hasAuthor()
            ? [
                '@type' => 'Person',
                'name' => $model->author_name,
                'jobTitle' => $model->t('author_role'),
                'description' => self::clean($model->t('author_bio')),
                'image' => $model->author_picture ? asset($imageDir . '/' . $model->author_picture) : null,
            ]
            : ['@id' => self::id('organization')];

        return [
            '@type' => $type,
            '@id' => $url . '#article',
            'mainEntityOfPage' => ['@id' => url()->current() . '#webpage'],
            'url' => $url,
            'headline' => Str::limit(self::clean($model->t('title')), 110, '…'),
            'description' => $model->excerpt(300),
            'image' => $model->picture ? asset($imageDir . '/' . $model->picture) : null,
            'datePublished' => $model->publishedDate()->toIso8601String(),
            'dateModified' => $model->updated_at
                ? max($model->updated_at, $model->publishedDate())->toIso8601String()
                : null,
            'author' => $author,
            'publisher' => ['@id' => self::id('organization')],
            'articleSection' => $model->category?->name_en,
            'inLanguage' => 'en',
            'timeRequired' => 'PT' . $model->readingTime() . 'M',
        ];
    }

    /** ItemList of links, e.g. the cards on a listing page. */
    public static function itemList(iterable $items, callable $name, callable $url, int $startPosition = 1): array
    {
        $elements = [];
        $position = $startPosition;
        foreach ($items as $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => self::clean($name($item)),
                'url' => $url($item),
            ];
        }

        return ['@type' => 'ItemList', 'itemListElement' => $elements];
    }

    public static function faqPage(iterable $faqs, ?string $name, ?string $description): array
    {
        $questions = [];
        foreach ($faqs as $faq) {
            if (!trim((string) $faq->question) || !trim((string) $faq->answer)) {
                continue;
            }
            $questions[] = [
                '@type' => 'Question',
                'name' => self::clean($faq->question),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => self::clean($faq->answer)],
            ];
        }

        return self::webPage($name, $description, 'FAQPage', ['mainEntity' => $questions]);
    }

    /** A doctoral program the consultancy advises on, modelled as a Service it provides. */
    public static function program($program): array
    {
        $de = self::locale() == 'de';

        return [
            '@type' => 'Service',
            '@id' => route('program', $program->slug) . '#service',
            'name' => $de ? $program->name_de : $program->name_en,
            'description' => self::clean($de ? $program->short_description_de : $program->short_description_en),
            'url' => route('program', $program->slug),
            'image' => $program->picture ? asset('images/programs/' . $program->picture) : null,
            'provider' => ['@id' => self::id('organization')],
            'serviceType' => 'Doctoral program consulting',
        ];
    }

    /** <script type="application/ld+json"> with the given nodes in one @graph. */
    public static function render(array ...$nodes): HtmlString
    {
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_map([self::class, 'withoutEmpty'], $nodes)],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT
        );

        return new HtmlString('<script type="application/ld+json">' . $json . '</script>');
    }

    /** Plain text: no tags, no entities, collapsed whitespace. */
    private static function clean(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return $text === '' ? null : $text;
    }

    /** Drop null / empty values so the output only contains real data. */
    private static function withoutEmpty(array $node): array
    {
        $isList = array_is_list($node);
        foreach ($node as $key => $value) {
            if (is_array($value)) {
                $value = self::withoutEmpty($value);
                $node[$key] = $value;
            }
            if ($value === null || $value === '' || $value === []) {
                unset($node[$key]);
            }
        }

        return $isList ? array_values($node) : $node;
    }
}
