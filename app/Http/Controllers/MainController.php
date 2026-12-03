<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App;
use Mail;
use Session;
use Cookie;

use App\Models\Faq;
use App\Models\Degree;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Fact;
use App\Models\FactCategory;
use App\Models\PressRelease;
use App\Models\PressReleaseCategory;
use App\Models\CustomRoute;
use App\Models\SiteFile;
use Illuminate\Support\Facades\Auth;
use App\App\Models\MetaText;

use App\Http\Requests\ContactRequest;

use App\Mail\ContactEmail;

use App\Rules\Recaptcha;

class MainController extends Controller
{
    public function changeLanguage($lang)
    {
        if ($lang == 'de') {
            App::setLocale('de');
            Session::put('locale', 'de');
        } else {
            App::setLocale('en');
            Session::put('locale', 'en');
        }
        return redirect()->back();
    }

    public function acceptCookies() {
        Cookie::queue('accept_cookies', 1, (86400 * 90));
        // Accepting all also turns on every individual category, so the settings modal reflects it.
        Cookie::queue('youtube', 'true', (86400 * 90));
        Cookie::queue('google_analytics', 'true', (86400 * 90));
        return 'Cookies accepted';
    }

    public function llmsTxt(){
        // Edited in Admin > llms.txt; falls back to resources/defaults/llms.txt.
        return response(SiteFile::contentOf('llms.txt'), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(){
        // Public, indexable pages (named routes from routes/web.php).
        $pages = [
            ['route' => 'welcome',        'priority' => '1.0'],
            ['route' => 'programs',       'priority' => '0.9'],
            ['route' => 'calculator',     'priority' => '0.8'],
            ['route' => 'news-explorer',  'priority' => '0.8'],
            ['route' => 'facts-hub',      'priority' => '0.8'],
            ['route' => 'press-releases', 'priority' => '0.8'],
            ['route' => 'faq',           'priority' => '0.7'],
            ['route' => 'contact',        'priority' => '0.7'],
            ['route' => 'professorship',  'priority' => '0.7'],
            ['route' => 'legal',          'priority' => '0.7'],
            ['route' => 'terms-of-use',   'priority' => '0.3'],
            ['route' => 'privacy-policy', 'priority' => '0.3'],
            ['route' => 'imprint',        'priority' => '0.3'],
            ['route' => 'accessibility',  'priority' => '0.3'],
        ];
        $news = News::published()->orderByDesc('published_at')->get();
        $facts = Fact::published()->orderByDesc('published_at')->get();
        $press_releases = PressRelease::published()->orderByDesc('published_at')->get();
        $programs = Program::all();
        return response()
            ->view('sitemap', compact('pages', 'programs', 'news', 'facts', 'press_releases'))
            ->header('Content-Type', 'application/xml');
    }

    public function customCookies(Request $request) {
        $input_states = $request->all()['input_states'];
        foreach($input_states as $key => $state) {
            Cookie::queue($key, $state, (86400 * 90));
        }
        return "Custom cookies accepted";
    }

    public function showWelcome(){
        $programs = Program::get();
        $testimonials = Testimonial::inRandomOrder()->take(3)->get();
        $texts = $this->getTexts('homepage');
        $meta = $this->getMeta('homepage');

        // Features section: first text is the heading, then title/text pairs per card.
        $feature_texts = $this->getTexts('homepage-features')->sortBy('id')->values();
        $features_heading = $feature_texts->first()?->text;
        $features = $feature_texts->slice(1)->chunk(2)
            ->map(fn ($pair) => ['title' => $pair->first()->text, 'text' => $pair->last()->text])
            ->values();

        // About section (white band): heading, body (blank line = new paragraph), button.
        $about_texts = $this->getTexts('homepage-about')->keyBy(fn ($t) => preg_replace('/\(EN\)$/', '', $t->name_en));
        $about = [
            'heading' => $about_texts->get('About Section Heading')?->text,
            'paragraphs' => array_values(array_filter(array_map('trim',
                preg_split('/\R\s*\R/', (string) $about_texts->get('About Section Text')?->text)))),
            'button_label' => $about_texts->get('About Section Button Label')?->text,
            'button_link' => $about_texts->get('About Section Button Link')?->text,
        ];

        // Highlights section (blue band): heading + items, looked up by row name.
        $highlight_texts = $this->getTexts('homepage-highlights')->keyBy(fn ($t) => preg_replace('/\(EN\)$/', '', $t->name_en));
        $highlights_heading = $highlight_texts->get('Highlights Section Heading')?->text;
        $highlights = collect(range(1, 3))
            ->map(fn ($i) => [
                'title' => $highlight_texts->get("Highlight {$i} Title")?->text,
                'text' => $highlight_texts->get("Highlight {$i} Text")?->text,
                'button_label' => $highlight_texts->get("Highlight {$i} Button Label")?->text,
                'button_link' => $highlight_texts->get("Highlight {$i} Button Link")?->text,
            ])
            ->filter(fn ($h) => $h['title'] || $h['text'])
            ->values();

        // Latest news section: the 3 newest published News Explorer articles.
        $news_texts = $this->getTexts('homepage-news')->keyBy(fn ($t) => preg_replace('/\(EN\)$/', '', $t->name_en));
        $latest_news_texts = [
            'heading' => $news_texts->get('Latest News Heading')?->text,
            'intro' => $news_texts->get('Latest News Intro')?->text,
            'button_label' => $news_texts->get('Latest News Button Label')?->text ?: 'Read More',
        ];
        $latest_news = News::published()
            ->with('sections')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

    	return view('welcome')
            ->with('texts',$texts)
            ->with('latest_news_texts', $latest_news_texts)
            ->with('latest_news', $latest_news)
            ->with('meta',$meta)
            ->with('features_heading', $features_heading)
            ->with('features', $features)
            ->with('about', $about)
            ->with('highlights_heading', $highlights_heading)
            ->with('highlights', $highlights)
            ->with('testimonials', $testimonials)
            ->with('programs', $programs);
    }

    public function showAllPrograms(){
        $programs = Program::get();
        $meta = $this->getMeta('programs');
        return view('programs')
            ->with('programs',$programs)
            ->with('meta',$meta);
    }

    public function showSingleProgram($slug){
    	$program = Program::where('slug', $slug)->first();
        $previous_program = Program::find($program->id - 1) ?? Program::orderBy('id', 'desc')->first();
        $next_program = Program::find($program->id + 1) ?? Program::first();
    	return view('program')
            ->with('program',$program)
            ->with('previous_program',$previous_program)
            ->with('next_program',$next_program);
    }

    public function showProfessorship(){
        $texts = $this->getTexts('professorship');
        $meta = $this->getMeta('professorship');
        return view('professorship')
            ->with('meta',$meta)
            ->with('texts',$texts);
    }

    public function showLegal(){
        $texts = $this->getTexts('legal');
        $meta = $this->getMeta('legal');
        return view('legal')
            ->with('meta',$meta)
            ->with('texts',$texts);
    }

    public function showNewsExplorer (Request $request){
        $meta = $this->getMeta('blog');
        $categories = NewsCategory::whereIn('id', News::published()->select('category_id'))->get();
        $active_category = $request->integer('category') ?: null;

        $news = News::published()
            ->with(['category', 'sections'])
            ->when($active_category, fn ($q) => $q->where('category_id', $active_category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('news', compact('meta', 'news', 'categories', 'active_category'));
    }

    public function showNewsExplorerDetail ($slug){
        $news = News::with(['category', 'sections'])
            ->where(fn ($q) => $q->where('slug', $slug)->orWhere('slug_de', $slug))
            ->when(!Auth::check(), fn ($q) => $q->published()) // admins can preview drafts
            ->firstOrFail();

        // English-only: old German slugs redirect to the English URL.
        if ($slug !== $news->slug) {
            return redirect()->route('single-news', $news->slug, 301);
        }

        // Related: same category first, then the latest other articles.
        $related = News::published()->with('sections')->where('id', '!=', $news->id)
            ->orderByRaw('category_id = ? desc', [$news->category_id])
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('single-news', compact('news', 'related'));
    }

    public function showFactsHub (Request $request){
        $meta = $this->getMeta('facts-hub');
        $categories = FactCategory::whereIn('id', Fact::published()->select('category_id'))->get();
        $active_category = $request->integer('category') ?: null;

        $facts = Fact::published()
            ->with(['category', 'sections'])
            ->when($active_category, fn ($q) => $q->where('category_id', $active_category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('facts-hub', compact('meta', 'facts', 'categories', 'active_category'));
    }

    public function showFactsHubDetail ($slug){
        $fact = Fact::with(['category', 'sections'])
            ->where('slug', $slug)
            ->when(!Auth::check(), fn ($q) => $q->published()) // admins can preview drafts
            ->firstOrFail();

        // Related: same category first, then the latest other facts.
        $related = Fact::published()->with('sections')->where('id', '!=', $fact->id)
            ->orderByRaw('category_id = ? desc', [$fact->category_id])
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('single-fact', compact('fact', 'related'));
    }

    public function showPressReleases (Request $request){
        $meta = $this->getMeta('press-releases');
        $categories = PressReleaseCategory::whereIn('id', PressRelease::published()->select('category_id'))->get();
        $active_category = $request->integer('category') ?: null;

        $releases = PressRelease::published()
            ->with(['category', 'sections'])
            ->when($active_category, fn ($q) => $q->where('category_id', $active_category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('press-releases', compact('meta', 'releases', 'categories', 'active_category'));
    }

    public function showPressReleaseDetail ($slug){
        $release = PressRelease::with(['category', 'sections'])
            ->where('slug', $slug)
            ->when(!Auth::check(), fn ($q) => $q->published()) // admins can preview drafts
            ->firstOrFail();

        // Related: same category first, then the latest other press releases.
        $related = PressRelease::published()->with('sections')->where('id', '!=', $release->id)
            ->orderByRaw('category_id = ? desc', [$release->category_id])
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('single-press-release', compact('release', 'related'));
    }

    public function showFaq(){
        $faqs = Faq::all();
        $meta = $this->getMeta('faq');
    	return view('faq',compact('faqs','meta'));
    }

    // All the resources page return the same view because they are the same (only text is different)
    public function showTermsOfUse (){
        $text = $this->getTexts('terms')[0]->text;
        $meta = $this->getMeta('terms');
        return view('resources_template')
            ->with('meta', $meta)
            ->with('text', $text);
    }

    public function showPrivacyPolicy (){
        $text = $this->getTexts('privacy')[0]->text;
        return view('privacy')
            ->with('text', $text);
    }

    public function showImprint (){
        $text = $this->getTexts('imprint')[0]->text;
        return view('imprint')
            ->with('text', $text);
    }

    public function showAccessibility (){
        $text = $this->getTexts('accessibility')[0]->text;
        return view('accessibility')
            ->with('text', $text);
    }
    //End of resources template

    public function showContact(){
        $meta = $this->getMeta('contact');

        // First text is the heading, then the intro, then title/text pairs per card.
        $texts = $this->getTexts('contact')->sortBy('id')->values();
        $heading = $texts->get(0)?->text;
        $intro = $texts->get(1)?->text;
        $cards = $texts->slice(2)->chunk(2)
            ->map(fn ($pair) => ['title' => $pair->first()->text, 'text' => $pair->last()->text])
            ->values();


        // Form labels: the texts of the former contact modal (footer texts 11-18).
        $form_texts = $this->getTexts('footer')->sortBy('id')->values();

        return view('contact', compact('meta', 'heading', 'intro', 'cards', 'form_texts'));
    }

    public function sendEmail(Request $request){
        $request->validate([
            "first_name" => "required|max:40",
            "last_name" => "required|max:40",
            "email" => "required|email|max:40",
            "phone" => "max:40",
            "message"=>"required|max:2000",
            'g-recaptcha-response' => [ 'required', 'string', new Recaptcha ]]
       );

        $input = $request->only("first_name","last_name","email","phone","message");
        try {
            Mail::to('hello@onsites.com')->send(new ContactEmail($input));
        } catch (Exception $e) {
            info($e->getMessage());
        }
        return redirect()->to(route('contact').'#contact-form')->with('contact_sent', true);
    }
}
