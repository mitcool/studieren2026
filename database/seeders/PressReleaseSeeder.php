<?php

namespace Database\Seeders;

use App\Models\PressRelease;
use App\Models\PressReleaseCategory;
use App\Models\PressReleaseSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Dummy press releases for local development / previewing the layout.
 * Images are copied from public/facts into public/press-release-images.
 *
 *   php artisan db:seed --class=PressReleaseSeeder
 *
 * Safe to re-run: releases are matched by slug and skipped if they exist.
 */
class PressReleaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'company'      => $this->category('Company News', 'Unternehmensnachrichten'),
            'partnerships' => $this->category('Partnerships', 'Partnerschaften'),
            'events'       => $this->category('Events', 'Veranstaltungen'),
        ];

        foreach ($this->releases() as $data) {
            if (PressRelease::where('slug', $data['slug'])->exists()) {
                $this->command?->warn("Skipped (exists): {$data['slug']}");
                continue;
            }

            DB::transaction(function () use ($data, $categories) {
                $release = PressRelease::create([
                    'category_id'    => $categories[$data['category']]->id,
                    'title_en'       => $data['title'],
                    'lead_en'        => $data['lead'],
                    'slug'           => $data['slug'],
                    'picture'        => $this->copyImage($data['picture']),
                    'picture_alt_en' => $data['picture_alt'],
                    'author_name'    => 'Press Office',
                    'author_role_en' => 'Promotionsberatung.net',
                    'is_published'   => true,
                    'published_at'   => $data['published_at'],
                ]);

                foreach ($data['sections'] as $position => $section) {
                    if (!empty($section['image'])) {
                        $section['image'] = $this->copyImage($section['image']);
                    }
                    foreach ($section['settings']['images'] ?? [] as $i => $img) {
                        $section['settings']['images'][$i]['file'] = $this->copyImage($img['file']);
                    }
                    PressReleaseSection::create($section + [
                        'press_release_id' => $release->id,
                        'position'         => $position,
                    ]);
                }
            });

            $this->command?->info("Created: {$data['slug']}");
        }
    }

    private function category(string $en, string $de): PressReleaseCategory
    {
        $category = PressReleaseCategory::where('name_en', $en)->first();
        if (!$category) {
            $category = new PressReleaseCategory();
            $category->name_en = $en;
            $category->name_de = $de;
            $category->save();
        }
        return $category;
    }

    /** Copy a sample image from public/facts so each release owns its own file. */
    private function copyImage(string $source): string
    {
        $dir = public_path('press-release-images');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = pathinfo($source, PATHINFO_FILENAME) . '_' . Str::random(6) . '.' . pathinfo($source, PATHINFO_EXTENSION);
        copy(public_path('facts/' . $source), $dir . DIRECTORY_SEPARATOR . $name);
        return $name;
    }

    private function releases(): array
    {
        return [
            [
                'category'     => 'company',
                'slug'         => 'promotionsberatung-launches-new-doctoral-guidance-programme',
                'title'        => 'Promotionsberatung.net Launches New Guidance Programme for Doctoral Candidates',
                'lead'         => 'Promotionsberatung.net today announced a new structured guidance programme that supports prospective doctoral candidates from the first idea to a successful enrolment.',
                'picture'      => 'phd-vs-professional-doctorate-the-key_1795444159_A806m.jpg',
                'picture_alt'  => 'Doctoral candidate planning a research project',
                'published_at' => now()->subDays(2)->setTime(9, 0),
                'sections'     => [
                    [
                        'type'    => 'text',
                        'heading_en' => 'A clear path to the doctorate',
                        'body_en' => '<p>The new programme combines an initial eligibility check, a personal consultation and ongoing support during the application phase. Candidates receive a tailored roadmap that outlines suitable universities, admission requirements and realistic timelines.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus posuere velit aliquet. Donec ullamcorper nulla non metus auctor fringilla.</p>',
                    ],
                    [
                        'type'       => 'quote',
                        'body_en'    => 'Many highly qualified professionals give up on the doctorate because the first steps seem complicated. Our goal is to make those steps transparent and manageable.',
                        'caption_en' => 'Spokesperson, Promotionsberatung.net',
                    ],
                    [
                        'type'         => 'image_text',
                        'heading_en'   => 'What the programme includes',
                        'body_en'      => '<ul><li>Free initial eligibility assessment</li><li>Shortlist of matching doctoral programmes</li><li>Support with the research proposal and application documents</li><li>Guidance on financing options</li></ul>',
                        'image'        => 'illustration_1795444159_AXiFe.jpg',
                        'image_alt_en' => 'Illustration of the guidance process',
                        'settings'     => ['image_position' => 'right'],
                    ],
                    [
                        'type'       => 'cta',
                        'heading_en' => 'Find the right doctoral programme',
                        'body_en'    => '<p>Browse the current programmes and check your eligibility today.</p>',
                        'settings'   => ['button_label_en' => 'View programmes', 'button_url' => '/doctoral-programs'],
                    ],
                ],
            ],
            [
                'category'     => 'partnerships',
                'slug'         => 'new-university-partnership-expands-doctoral-options',
                'title'        => 'New University Partnership Expands Doctoral Options for Working Professionals',
                'lead'         => 'A new cooperation with a European partner university gives working professionals access to part-time doctoral programmes with flexible attendance requirements.',
                'picture'      => 'admission-requirements-for-doctoral-prog_1795444160_g3AYh.jpg',
                'picture_alt'  => 'University campus building',
                'published_at' => now()->subDays(12)->setTime(10, 30),
                'sections'     => [
                    [
                        'type'       => 'text',
                        'heading_en' => 'Flexible formats for professionals',
                        'body_en'    => '<p>The partnership focuses on part-time and blended doctoral formats that can be combined with full-time employment. Candidates benefit from structured supervision, regular colloquia and online research seminars.</p><p>Vestibulum id ligula porta felis euismod semper. Cras mattis consectetur purus sit amet fermentum. Maecenas faucibus mollis interdum.</p>',
                    ],
                    [
                        'type'         => 'image',
                        'image'        => 'full-width-image_1795444159_WZl0Z.jpg',
                        'image_alt_en' => 'Lecture hall at the partner university',
                        'caption_en'   => 'The partner university offers modern research facilities.',
                    ],
                    [
                        'type'       => 'text',
                        'heading_en' => 'Application timeline',
                        'body_en'    => '<p>Applications for the first intake open next month. Interested candidates can request an eligibility check through Promotionsberatung.net and will be informed about available research areas and supervisors.</p>',
                    ],
                ],
            ],
            [
                'category'     => 'events',
                'slug'         => 'online-information-evening-doctorate-alongside-career',
                'title'        => 'Online Information Evening: Doctorate Alongside Your Career',
                'lead'         => 'Promotionsberatung.net invites prospective candidates to a free online information evening about earning a doctorate while staying in employment.',
                'picture'      => 'what-does-a-doctorate-cost-fees-and-fun_1795444159_xnIGT.jpg',
                'picture_alt'  => 'Participants in an online information session',
                'published_at' => now()->subDays(25)->setTime(14, 0),
                'sections'     => [
                    [
                        'type'       => 'text',
                        'heading_en' => 'Agenda',
                        'body_en'    => '<p>The 90-minute session covers admission requirements, programme formats, costs and financing as well as typical timelines. Participants can ask questions live during an open Q&amp;A segment.</p><p>Nullam quis risus eget urna mollis ornare vel eu leo. Aenean lacinia bibendum nulla sed consectetur.</p>',
                    ],
                    [
                        'type'     => 'gallery',
                        'settings' => ['images' => [
                            ['file' => 'gallery-1_1795444159_k1gj2.jpg', 'alt' => 'Impression from a previous event'],
                            ['file' => 'gallery-2_1795444159_Qa1wO.jpg', 'alt' => 'Speakers at a previous event'],
                            ['file' => 'gallery-3_1795444159_2WGpp.jpg', 'alt' => 'Q&A session'],
                        ]],
                        'caption_en' => 'Impressions from previous information evenings.',
                    ],
                    [
                        'type'       => 'cta',
                        'heading_en' => 'Reserve your spot',
                        'body_en'    => '<p>Participation is free of charge. Places are limited.</p>',
                        'settings'   => ['button_label_en' => 'Contact us', 'button_url' => '/'],
                    ],
                ],
            ],
        ];
    }
}
