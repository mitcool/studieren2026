<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Generates the 1200x630 Open Graph / Twitter Card share images in public/images/og/.
 *
 * Each card: white panel with the logo and the page title (Montserrat, brand navy,
 * gold underline), a gold divider and a cropped photo on the right.
 * Files are named {key}-{lang}.jpg; the social-meta partial falls back to -en
 * when a language has no card of its own.
 *
 *   php artisan og:images
 */
class GenerateOgImages extends Command
{
    protected $signature = 'og:images';
    protected $description = 'Generate the Open Graph / Twitter Card share images in public/images/og';

    private const W = 1200;
    private const H = 630;
    private const PANEL = 730;   // width of the white text panel
    private const DIVIDER = 8;   // gold divider between panel and photo
    private const PAD = 64;

    /** key => [photo, horizontal focus 0..1, titles by language (null = logo-only card)] */
    private const CARDS = [
        'default'       => ['hats.png',              0.40, ['en' => null, 'de' => null]],
        'home'          => ['hats.png',              0.40, ['en' => 'Your partner for doctoral studies', 'de' => 'Ihr Partner für die Promotion']],
        'programs'      => ['programs-bgn.png',      0.67, ['en' => 'Doctoral programs', 'de' => 'Promotions­programme']],
        'calculator'    => ['programs-bgn.png',      0.67, ['en' => 'Doctorate: yes or no? Check your chances', 'de' => 'Promotion: ja oder nein? Chancen prüfen']],
        'news'          => ['hats.png',              0.75, ['en' => 'News Explorer']],
        'facts'         => ['hats.png',              0.25, ['en' => 'Facts Hub']],
        'press'         => ['professorship-bgn.png', 0.64, ['en' => 'Press releases']],
        'faq'           => ['hats.png',              0.55, ['en' => 'Questions & answers about the doctorate', 'de' => 'Fragen & Antworten zur Promotion']],
        'contact'       => ['programs-bgn.png',      0.67, ['en' => 'Contact us', 'de' => 'Kontakt']],
        'professorship' => ['professorship-bgn.png', 0.64, ['en' => 'How to become a professor', 'de' => 'Wie wird man Professor?']],
        'legal'         => ['professorship-bgn.png', 0.64, ['en' => 'Recognition of foreign doctorates', 'de' => 'Anerkennung ausländischer Doktortitel']],
    ];

    private const TAGLINE = [
        'en' => 'Doctoral programs, advice and resources',
        'de' => 'Promotionsprogramme, Beratung und Wissen',
    ];

    public function handle(): int
    {
        $outDir = public_path('images/og');
        if (!is_dir($outDir)) {
            mkdir($outDir, 0755, true);
        }

        foreach (self::CARDS as $key => [$photo, $focus, $titles]) {
            foreach ($titles as $lang => $title) {
                $img = $this->card(public_path('images/'.$photo), $focus, $title, $lang);
                $file = "$outDir/$key-$lang.jpg";
                imagejpeg($img, $file, 85);
                imagedestroy($img);
                $this->line(sprintf('  %-28s %4d KB', "images/og/$key-$lang.jpg", filesize($file) / 1024));
            }
        }

        $this->info('Share images generated.');
        return self::SUCCESS;
    }

    private function card(string $photoPath, float $focus, ?string $title, string $lang): \GdImage
    {
        $img = imagecreatetruecolor(self::W, self::H);
        imagealphablending($img, true);
        imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255));

        $navy = imagecolorallocate($img, 0x0B, 0x2A, 0x4A);
        $gold = imagecolorallocate($img, 0xC9, 0xA2, 0x5E);
        $grey = imagecolorallocate($img, 0x5F, 0x6B, 0x7A);

        // Photo on the right, cropped to fill, centred on the focus point.
        $this->placePhoto($img, $photoPath, $focus, self::PANEL + self::DIVIDER);
        imagefilledrectangle($img, self::PANEL, 0, self::PANEL + self::DIVIDER - 1, self::H, $gold);

        $bold = resource_path('fonts/Montserrat-Bold.ttf');
        $semi = resource_path('fonts/Montserrat-SemiBold.ttf');
        $textWidth = self::PANEL - 2 * self::PAD;

        if ($title === null) {
            // Logo-only card: large logo and the tagline, centred in the panel.
            [$lw, $lh] = $this->placeLogo($img, 0, 0, 250, dryRun: true);
            $tag = self::TAGLINE[$lang];
            for ($tagSize = 28; $tagSize > 16 && $this->textWidth($semi, $tagSize, $tag) > $textWidth; $tagSize--);
            $top = (int) ((self::H - ($lh + 40 + $tagSize)) / 2);
            $this->placeLogo($img, (int) ((self::PANEL - $lw) / 2), $top, 250);
            $tw = $this->textWidth($semi, $tagSize, $tag);
            imagettftext($img, $tagSize, 0, (int) ((self::PANEL - $tw) / 2), $top + $lh + 40 + $tagSize, $navy, $semi, $tag);
            return $img;
        }

        // Logo top-left.
        $this->placeLogo($img, self::PAD - 8, 44, 120);

        // Title: largest size (60 down to 38) that fits in three lines.
        for ($size = 60; $size >= 38; $size -= 2) {
            $lines = $this->wrap($bold, $size, $title, $textWidth);
            if (count($lines) <= 3) {
                break;
            }
        }
        $lineHeight = (int) round($size * 1.3);
        $blockHeight = count($lines) * $lineHeight;
        $y = (int) (190 + (300 - $blockHeight) / 2) + $size; // vertically centred in the 190..490 band
        foreach ($lines as $line) {
            imagettftext($img, $size, 0, self::PAD, $y, $navy, $bold, $line);
            $y += $lineHeight;
        }
        imagefilledrectangle($img, self::PAD, $y - $lineHeight + 34, self::PAD + 90, $y - $lineHeight + 40, $gold);

        imagettftext($img, 22, 0, self::PAD, self::H - 52, $grey, $semi, 'promotionsberatung.net');

        return $img;
    }

    /** @return array{int,int} drawn width and height */
    private function placeLogo(\GdImage $img, int $x, int $y, int $height, bool $dryRun = false): array
    {
        $logo = imagecreatefrompng(public_path('images/logo.png'));
        $w = (int) round(imagesx($logo) * $height / imagesy($logo));
        if (!$dryRun) {
            imagecopyresampled($img, $logo, $x, $y, 0, 0, $w, $height, imagesx($logo), imagesy($logo));
        }
        imagedestroy($logo);
        return [$w, $height];
    }

    private function placePhoto(\GdImage $img, string $path, float $focus, int $x): void
    {
        $src = imagecreatefromstring(file_get_contents($path));
        $sw = imagesx($src);
        $sh = imagesy($src);
        $dw = self::W - $x;
        $dh = self::H;

        // Cover: crop the source to the target aspect ratio.
        $cropH = $sh;
        $cropW = (int) round($sh * $dw / $dh);
        if ($cropW > $sw) {
            $cropW = $sw;
            $cropH = (int) round($sw * $dh / $dw);
        }
        $cx = (int) max(0, min($sw - $cropW, $focus * $sw - $cropW / 2));
        $cy = (int) (($sh - $cropH) / 2);

        imagecopyresampled($img, $src, $x, 0, $cx, $cy, $dw, $dh, $cropW, $cropH);
        imagedestroy($src);
    }

    private function textWidth(string $font, int $size, string $text): int
    {
        $box = imagettfbbox($size, 0, $font, $text);
        return $box[2] - $box[0];
    }

    /** Greedy word wrap; a soft hyphen (U+00AD) inside a word is a possible break point. */
    private function wrap(string $font, int $size, string $text, int $maxWidth): array
    {
        $lines = [];
        $current = '';
        foreach (explode(' ', $text) as $word) {
            $candidate = $current === '' ? $word : "$current $word";
            if ($this->textWidth($font, $size, str_replace("\u{AD}", '', $candidate)) <= $maxWidth) {
                $current = $candidate;
                continue;
            }
            // Try breaking the word at a soft hyphen.
            if (str_contains($word, "\u{AD}")) {
                [$head, $tail] = explode("\u{AD}", $word, 2);
                $withHead = ($current === '' ? '' : "$current ").$head.'-';
                if ($this->textWidth($font, $size, $withHead) <= $maxWidth) {
                    $lines[] = $withHead;
                    $current = str_replace("\u{AD}", '', $tail);
                    continue;
                }
            }
            if ($current !== '') {
                $lines[] = str_replace("\u{AD}", '', $current);
            }
            $current = $word;
        }
        if ($current !== '') {
            $lines[] = str_replace("\u{AD}", '', $current);
        }
        return $lines;
    }
}
