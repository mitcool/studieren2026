<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Every public page must carry complete Open Graph and Twitter Card tags with a large image. */
class SocialMetaTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'home' => ['/', 'og/home-en.jpg'],
            'programs' => ['/doctoral-programs', 'og/programs-en.jpg'],
            'calculator' => ['/calculator', 'og/calculator-en.jpg'],
            'news' => ['/news-explorer', 'og/news-en.jpg'],
            'facts' => ['/facts-hub', 'og/facts-en.jpg'],
            'press' => ['/press-releases', 'og/press-en.jpg'],
            'faq' => ['/faq', 'og/faq-en.jpg'],
            'contact' => ['/contact', 'og/contact-en.jpg'],
            'professorship' => ['/professorship', 'og/professorship-en.jpg'],
            'legal' => ['/legal', 'og/legal-en.jpg'],
            'imprint' => ['/imprint', 'og/default-en.jpg'],
            'privacy' => ['/privacy-policy', 'og/default-en.jpg'],
            'accessibility' => ['/accessibility', 'og/default-en.jpg'],
            'terms' => ['/terms-of-use', 'og/default-en.jpg'],
        ];
    }

    /** @dataProvider pages */
    public function test_page_has_social_tags(string $url, string $image): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        foreach (['og:title', 'og:description', 'og:url', 'og:type', 'og:image', 'og:image:alt'] as $property) {
            $this->assertMatchesRegularExpression('/<meta property="'.preg_quote($property, '/').'" content="[^"]+">/', $html, "$url: missing $property");
        }
        foreach (['twitter:title', 'twitter:description', 'twitter:image'] as $name) {
            $this->assertMatchesRegularExpression('/<meta name="'.preg_quote($name, '/').'" content="[^"]+">/', $html, "$url: missing $name");
        }
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertStringContainsString('images/'.$image.'"', $html, "$url: wrong share image");
        $this->assertFileExists(public_path('images/'.$image));
    }
}
