<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Dummy FAQs for local development / previewing the layout.
 *
 *   php artisan db:seed --class=FaqSeeder
 *
 * Safe to re-run: FAQs are matched by question and skipped if they exist.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->faqs() as [$question, $answer]) {
            if (Faq::where('question', $question)->exists()) {
                continue;
            }
            Faq::insert([
                'question' => $question,
                'answer'   => $answer,
            ]);
        }
    }

    private function faqs(): array
    {
        return [
            [
                'What is a doctoral consultancy?',
                'A doctoral consultancy supports prospective doctoral candidates in finding a suitable university, supervisor and programme, and guides them through the application and admission process.',
            ],
            [
                'Who can apply for a doctoral programme?',
                'Generally, applicants need a Master\'s degree or an equivalent qualification. Specific requirements vary by university and programme, and we check your eligibility in an initial consultation.',
            ],
            [
                'How long does a doctorate usually take?',
                'Most doctoral programmes take between three and five years, depending on the field of study, the programme format and whether you study full-time or part-time.',
            ],
            [
                'Can I complete a doctorate while working full-time?',
                'Yes. Many of our programmes are designed for working professionals and offer flexible schedules, distance learning components and block seminars.',
            ],
            [
                'Do I need to speak German?',
                'Not necessarily. Several partner universities offer doctoral programmes taught and supervised entirely in English.',
            ],
            [
                'How much does a doctoral programme cost?',
                'Costs depend on the university and programme. We provide a transparent overview of tuition fees and any additional costs before you commit to anything.',
            ],
            [
                'How do I find a suitable supervisor?',
                'We use our network of partner universities and professors to match your research interests with a suitable supervisor and arrange initial contact.',
            ],
            [
                'Is the doctoral degree internationally recognised?',
                'Yes. All degrees are awarded by state-accredited universities and are recognised internationally.',
            ],
            [
                'What documents do I need for my application?',
                'Typically you need your degree certificates, transcripts, a CV, a research proposal and, where required, proof of language proficiency. We help you prepare a complete application.',
            ],
            [
                'How do I get started?',
                'Simply get in touch via our contact form or use the chance calculator. We will arrange a free initial consultation to discuss your goals and options.',
            ],
        ];
    }
}
