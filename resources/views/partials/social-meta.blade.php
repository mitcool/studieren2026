{{--
    Description, Open Graph and Twitter Card tags for every public page.

    Pages feed it through optional sections (all plain text, no tags):
      @section('description', '...')  page description (also used for og/twitter)
      @section('og_title', '...')      share title; defaults to the 'title' section
      @section('og_image', '...')      absolute image URL (e.g. an article's own picture)
      @section('og_card', 'faq')       a generated share card from public/images/og/{card}-{lang}.jpg
                                       (php artisan og:images); used when there is no og_image
      @section('og_type', 'article')   defaults to 'website'
    With neither og_image nor og_card the generic "default" card is used.
--}}
@php
    $socialText = fn (string $section) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($__env->yieldContent($section)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $socialLang = \App\Support\Schema::locale() == 'de' ? 'de' : 'en';

    $socialTitle = $socialText('og_title') ?: $socialText('title') ?: \App\Support\Schema::NAME;
    $socialDescription = \Illuminate\Support\Str::limit($socialText('description') ?: ($socialLang == 'de'
        ? 'Promotionsberatung.net – Ihr Partner für die Promotion. Promotionsprogramme, Beratung und Wissen rund um den Doktortitel.'
        : 'Promotionsberatung.net – your trusted partner for doctoral studies. Explore our doctoral programs, services and resources.'), 200);
    $socialType = $socialText('og_type') ?: 'website';

    // Image: the page's own picture, else its generated share card (1200x630), else the default card.
    $socialImage = $socialText('og_image');
    $socialImageSize = null;
    if (!$socialImage) {
        $card = $socialText('og_card') ?: 'default';
        foreach (["$card-$socialLang", "$card-en", "default-$socialLang"] as $file) {
            if (is_file(public_path("images/og/$file.jpg"))) {
                $socialImage = asset("images/og/$file.jpg");
                $socialImageSize = [1200, 630];
                break;
            }
        }
    }
    $socialImage = $socialImage ?: asset('images/logo.png');
@endphp
<meta name="description" content="{{ $socialDescription }}">
<meta property="og:site_name" content="{{ \App\Support\Schema::NAME }}">
<meta property="og:locale" content="{{ $socialLang == 'de' ? 'de_DE' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ $socialLang == 'de' ? 'en_US' : 'de_DE' }}">
<meta property="og:type" content="{{ $socialType }}">
<meta property="og:title" content="{{ $socialTitle }}">
<meta property="og:description" content="{{ $socialDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $socialImage }}">
@if($socialImageSize)
<meta property="og:image:width" content="{{ $socialImageSize[0] }}">
<meta property="og:image:height" content="{{ $socialImageSize[1] }}">
@endif
<meta property="og:image:alt" content="{{ $socialTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $socialTitle }}">
<meta name="twitter:description" content="{{ $socialDescription }}">
<meta name="twitter:image" content="{{ $socialImage }}">
<meta name="twitter:image:alt" content="{{ $socialTitle }}">
