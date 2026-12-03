@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage('Welcome to Promotionsberatung', 'Welcome to Promotionsberatung, your trusted partner for academic excellence. Explore our services and resources to achieve your educational goals.', 'WebPage', [
		'about' => ['@id' => Schema::id('organization')],
		'breadcrumb' => null,
	]),
	Schema::itemList($programs, fn ($p) => Schema::locale() == 'de' ? $p->name_de : $p->name_en, fn ($p) => route('program', $p->slug)) + ['name' => 'Doctoral Programs'],
) }}
@endpush

@section('title')
Welcome to Promotionsberatung
@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Mit Promotionsberatung.net das passende Promotionsprogramm finden: PhD, DBA und weitere Doktortitel, persönliche Beratung zu Zulassung und Voraussetzungen sowie News und Fakten rund um die Promotion.' : 'Find the right doctoral program with Promotionsberatung.net: PhD, DBA and other doctorates, personal advice on admission and requirements, and news and facts about doctoral studies.') }}@endsection
@section('og_card', 'home')

@section('css')
<style type="text/css">
	.first-container{
		padding: 0;
		margin:0;
	}
	.first-container h1{
		font-size: 3rem;
	}
	.content{
		position: absolute;
		top:20%;
		left:10%;
	}
	.blue-star{
		background: #F2F7FB;
		color:#01509B;
		display: flex;
		align-items: center;
		justify-content: center;
		border-radius:50%;
		height:35px;
		width: 35px;
		font-size:16px;
		padding: 0;
		border:none;
	}
	.program-wrapper{
		opacity:0.8;
		transition: 0.4s;
		cursor: pointer;
	}
	.program-wrapper:hover{
		opacity: 1;
	}
	.program-link,
	.program-link:hover{
		color:black;
		text-decoration: none;
	}
	.jumbotron{
		padding:30px;
	}
	.row{
		padding-left: 0!important;
		padding-right: 0 !important;
	}
	.testimonial-wrapper{
		padding:30px;
	}
	.quotes{
		color:#01509B;
		font-size:20px;
		font-weight:bold;
	}
	.padding-30{
		padding:30px;
	}
	.padding-50{
		padding:50px;
	}
	.margin-top-50{
		margin-top:50px;
	}
	.margin-top-30{
		margin-top:30px;
	}
	.reason-heading{
		font-size:18px;
		font-weight: bold;
	}
	.reason-content{
		font-size:14px;
	}
	/* Features section (below hero) */
	.features{
		background: #EFEFEF;
		padding: 56px 16px 72px;
		color: #1F2A44;
	}
	.features-container{
		max-width: 1240px;
		margin: 0 auto;
		text-align: center;
	}
	.features-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.75rem, 3vw, 2.4rem);
		margin: 0;
		color: #1F2A44;
	}
	.features-rule{
		display: block;
		width: 245px;
		max-width: 70%;
		height: 3px;
		background: #E3C68A;
		margin: 18px auto 32px;
	}
	.features-grid{
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 18px;
	}
	.feature-card{
		background: #fff;
		border-radius: 24px;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
		padding: 32px 30px 28px;
	}
	.feature-title{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: 1.5rem;
		margin: 0;
		color: #1F2A44;
	}
	.feature-rule{
		display: block;
		width: 88px;
		height: 2px;
		background: #E3C68A;
		margin: 12px auto 16px;
	}
	.feature-text{
		font-size: 15px;
		line-height: 1.6;
		margin: 0;
	}
	@media (max-width: 991.98px){
		.features-grid{
			grid-template-columns: repeat(2, 1fr);
		}
	}
	@media (max-width: 575.98px){
		.features{
			padding: 40px 16px 48px;
		}
		.features-grid{
			grid-template-columns: 1fr;
		}
	}
	/* Latest news section (grey band after the highlights) */
	.latest-news{
		background: #EFEFEF;
		color: #1F2A44;
		padding: 48px 16px 56px;
	}
	.latest-news-container{
		max-width: 1040px;
		margin: 0 auto;
	}
	.latest-news-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.75rem, 3vw, 2.4rem);
		text-align: center;
		margin: 0;
		color: #1F2A44;
	}
	.latest-news-rule{
		display: block;
		width: 245px;
		max-width: 70%;
		height: 3px;
		background: #E3C68A;
		margin: 18px auto 24px;
	}
	.latest-news-intro{
		text-align: center;
		font-size: 16px;
		line-height: 1.6;
		max-width: 1000px;
		margin: 0 auto 36px;
	}
	.latest-news-grid{
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 16px;
	}
	.news-card{
		background: #fff;
		border-radius: 10px;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
		overflow: hidden;
		display: flex;
		flex-direction: column;
	}
	.news-card-media img{
		display: block;
		width: 100%;
		aspect-ratio: 17 / 10;
		object-fit: cover;
	}
	.news-card-body{
		padding: 18px 16px 18px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}
	.news-card-title{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: 1.05rem;
		line-height: 1.35;
		margin: 0;
	}
	.news-card-title a{
		color: #1F2A44;
		text-decoration: none;
	}
	.news-card-title a:hover{
		color: #0077C8;
	}
	.news-card-rule{
		display: block;
		width: 72px;
		height: 2px;
		background: #0077C8;
		margin: 12px 0 16px;
	}
	.news-card-text{
		font-size: 13px;
		line-height: 1.6;
		margin: 0;
		flex: 1;
	}
	.news-card-actions{
		text-align: right;
		margin-top: 12px;
	}
	.news-card-button{
		display: inline-block;
		background: #E3C68A;
		color: #1F2A44;
		font-size: 12px;
		padding: 6px 12px;
		border-radius: 6px;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
		text-decoration: none;
		transition: background .2s;
	}
	.news-card-button:hover,
	.news-card-button:focus{
		background: #d6b46f;
		color: #1F2A44;
	}
	.news-card-button:focus-visible{
		outline: 2px solid #1F2A44;
		outline-offset: 2px;
	}
	@media (max-width: 991.98px){
		.latest-news-grid{
			grid-template-columns: repeat(2, 1fr);
		}
	}
	@media (max-width: 575.98px){
		.latest-news{
			padding: 40px 16px 48px;
		}
		.latest-news-grid{
			grid-template-columns: 1fr;
		}
	}
	/* About section (white band between features and highlights) */
	.about{
		background: #fff;
		color: #1F2A44;
		padding: 48px 16px 40px;
	}
	.about-container{
		max-width: 1040px;
		margin: 0 auto;
	}
	.about-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.75rem, 3vw, 2.4rem);
		text-align: center;
		margin: 0;
		color: #1F2A44;
	}
	.about-rule{
		display: block;
		width: 245px;
		max-width: 70%;
		height: 3px;
		background: #E3C68A;
		margin: 18px auto 32px;
	}
	.about-text{
		font-size: 15px;
		line-height: 1.6;
		margin: 0 0 24px;
	}
	.about-actions{
		text-align: center;
		margin-top: 32px;
	}
	.about-button{
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
	}
	.about-button:focus-visible{
		outline-color: #1F2A44;
	}
	@media (max-width: 575.98px){
		.about{
			padding: 40px 16px 32px;
		}
	}
	/* Highlights section (blue band below the features) */
	.highlights{
		background: #0077C8;
		color: #fff;
		padding: 48px 16px 56px;
	}
	.highlights-container{
		max-width: 1040px;
		margin: 0 auto;
	}
	.highlights-heading{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: clamp(1.75rem, 3vw, 2.4rem);
		text-align: center;
		margin: 0;
		color: #fff;
	}
	.highlights-rule{
		display: block;
		width: 245px;
		max-width: 70%;
		height: 3px;
		background: #E3C68A;
		margin: 18px auto 28px;
	}
	.highlight + .highlight{
		margin-top: 32px;
	}
	.highlight-title{
		font-family: 'Montserrat', sans-serif;
		font-weight: 400;
		font-size: 1.5rem;
		margin: 0;
		color: #fff;
	}
	.highlight-rule{
		display: block;
		width: 245px;
		max-width: 60%;
		height: 3px;
		background: #fff;
		margin: 12px 0 24px;
	}
	.highlight-text{
		font-size: 15px;
		line-height: 1.6;
		margin: 0;
	}
	.highlight-actions{
		text-align: right;
		margin-top: 20px;
	}
	.highlight-button{
		display: inline-block;
		background: #E3C68A;
		color: #1F2A44;
		font-size: 17px;
		padding: 12px 18px;
		border-radius: 6px;
		text-decoration: none;
		transition: background .2s;
	}
	.highlight-button:hover,
	.highlight-button:focus{
		background: #d6b46f;
		color: #1F2A44;
	}
	.highlight-button:focus-visible{
		outline: 2px solid #fff;
		outline-offset: 2px;
	}
	@media (max-width: 575.98px){
		.highlights{
			padding: 40px 16px 48px;
		}
		.highlight-actions{
			text-align: left;
		}
	}

	@media only screen and (max-width:768px){
     	.main-img{
     		display: none;
     	}
     	.first-container{
     		padding:15px 20px;

     	}
     	.content{
     		position: relative !important;
     		left:0;
     		top:0;
     	}
     	.contact-us{
     		width:100%;
     		margin:10px 0;
     	}
     	.reasons-container{
     		margin:30px 0;
     		padding:20px;
     	}
     	.reason-heading{
			font-size:16px;
			padding-left:14px;
		}
		.reason-content{
			font-size:12px;
			padding-left:14px;
		}
		.doctorate-description,
		.guarantees-description{
			padding:20px;
		}
		.doctorate-description p,
		.guarantees-description p{
			font-size:15px;
			margin:20px 0;
		}
		.jumbotron{
			padding:10px;
		}
    }
</style>

@endsection
@section('content')

{{-- Hero (texts editable in admin: homepage texts 1-5) --}}
<x-hero
	:title="e($texts[0]->text).'<br>'.e($texts[1]->text)"
	:text="e($texts[2]->text).' '.e($texts[3]->text)"
	:button-text="$texts[4]->text"
	image="/images/programs-bgn.png"
/>

{{-- Features (texts: page "homepage-features" in the texts table) --}}
@if($features->isNotEmpty())
<section class="features">
	<div class="features-container">
		@if($features_heading)
			<h2 class="features-heading">{{ $features_heading }}</h2>
			<span class="features-rule" aria-hidden="true"></span>
		@endif
		<div class="features-grid">
			@foreach($features as $feature)
			<div class="feature-card">
				<h3 class="feature-title">{{ $feature['title'] }}</h3>
				<span class="feature-rule" aria-hidden="true"></span>
				<p class="feature-text">{{ $feature['text'] }}</p>
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

{{-- About (texts: page "homepage-about" in the texts table) --}}
@if($about['heading'] || $about['paragraphs'])
<section class="about">
	<div class="about-container">
		@if($about['heading'])
			<h2 class="about-heading">{{ $about['heading'] }}</h2>
			<span class="about-rule" aria-hidden="true"></span>
		@endif
		@foreach($about['paragraphs'] as $paragraph)
			<p class="about-text">{{ $paragraph }}</p>
		@endforeach
		@if($about['button_label'] && $about['button_link'])
			<div class="about-actions">
				<a href="{{ $about['button_link'] }}" class="highlight-button about-button">{{ $about['button_label'] }}</a>
			</div>
		@endif
	</div>
</section>
@endif

{{-- Highlights (texts: page "homepage-highlights" in the texts table) --}}
@if($highlights->isNotEmpty())
<section class="highlights">
	<div class="highlights-container">
		@if($highlights_heading)
			<h2 class="highlights-heading">{{ $highlights_heading }}</h2>
			<span class="highlights-rule" aria-hidden="true"></span>
		@endif
		@foreach($highlights as $highlight)
		<article class="highlight">
			@if($highlight['title'])
				<h3 class="highlight-title">{{ $highlight['title'] }}</h3>
				<span class="highlight-rule" aria-hidden="true"></span>
			@endif
			@if($highlight['text'])<p class="highlight-text">{{ $highlight['text'] }}</p>@endif
			@if($highlight['button_label'] && $highlight['button_link'])
				<div class="highlight-actions">
					<a href="{{ $highlight['button_link'] }}" class="highlight-button">{{ $highlight['button_label'] }}</a>
				</div>
			@endif
		</article>
		@endforeach
	</div>
</section>
@endif

{{-- Latest news: 3 newest News Explorer articles (texts: page "homepage-news") --}}
@if($latest_news->isNotEmpty())
<section class="latest-news">
	<div class="latest-news-container">
		@if($latest_news_texts['heading'])
			<h2 class="latest-news-heading">{{ $latest_news_texts['heading'] }}</h2>
			<span class="latest-news-rule" aria-hidden="true"></span>
		@endif
		@if($latest_news_texts['intro'])
			<p class="latest-news-intro">{{ $latest_news_texts['intro'] }}</p>
		@endif
		<div class="latest-news-grid">
			@foreach($latest_news as $item)
			<article class="news-card">
				<a href="{{ $item->url() }}" class="news-card-media" tabindex="-1" aria-hidden="true">
					<img src="{{ asset('news/'.$item->picture) }}" alt="" loading="lazy">
				</a>
				<div class="news-card-body">
					<h3 class="news-card-title"><a href="{{ $item->url() }}">{{ $item->t('title') }}</a></h3>
					<span class="news-card-rule" aria-hidden="true"></span>
					<p class="news-card-text">{{ $item->excerpt(170) }}</p>
					<div class="news-card-actions">
						<a href="{{ $item->url() }}" class="news-card-button">{{ $latest_news_texts['button_label'] }}<span class="visually-hidden">: {{ $item->t('title') }}</span></a>
					</div>
				</div>
			</article>
			@endforeach
		</div>
	</div>
</section>
@endif



@endsection