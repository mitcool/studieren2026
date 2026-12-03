@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($news->t('title'), $news->excerpt(160), 'WebPage', ['mainEntity' => ['@id' => $news->url() . '#article']], 'en'),
	Schema::article($news, 'NewsArticle', 'news'),
	Schema::breadcrumbs(['News Explorer' => route('news-explorer'), $news->t('title') => null]),
) }}
@endpush

@php
	$toc = $news->tableOfContents();
	$shareUrl = urlencode(url()->current());
	$shareTitle = urlencode($news->t('title'));
@endphp

@section('title'){{ $news->t('title') }} | Promotionsberatung.net @endsection

@section('description'){{ $news->excerpt(160) }}@endsection
@section('og_type', 'article')
@section('og_title'){{ $news->t('title') }}@endsection
@if($news->picture)
@section('og_image', asset('news/'.$news->picture))
@endif

@section('meta')
<link rel="canonical" href="{{ url()->current() }}">
<meta property="article:published_time" content="{{ $news->publishedDate()->toIso8601String() }}">
@if(!$news->is_published || $news->publishedDate()->isFuture())<meta name="robots" content="noindex">@endif
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
<main class="container ne-page">
	@if(!$news->is_published || $news->publishedDate()->isFuture())
		<div class="ne-draft-banner">Preview – this article is not published yet.
			<a href="{{ route('edit-single-news', $news->id) }}">Edit</a></div>
	@endif

	<nav class="ne-breadcrumb" aria-label="breadcrumb">
		<a href="{{ route('welcome') }}">Home</a><span class="sep">›</span>
		<a href="{{ route('news-explorer') }}">News Explorer</a><span class="sep">›</span>
		<span>{{ \Illuminate\Support\Str::limit($news->t('title'), 50) }}</span>
	</nav>

	<img src="{{ asset('news/'.$news->picture) }}" class="ne-hero" alt="{{ $news->t('picture_alt') ?: $news->t('title') }}">

	<div class="row g-5">
		<article class="col-lg-8 ne-article">
			<h1 class="ne-title">{{ $news->t('title') }}</h1>

			<div class="ne-meta">
				@if($news->category)<span class="badge-cat">{{ $news->category->name_en }}</span>@endif
				<span><i class="far fa-clock"></i> {{ $news->readingTime() }} min.</span>
				<span>Published on <time datetime="{{ $news->publishedDate()->toDateString() }}">{{ $news->publishedDate()->format('F j, Y') }}</time></span>
				@if($news->wasUpdatedAfterPublishing())
					<span>Updated on <time datetime="{{ $news->updated_at->toDateString() }}">{{ $news->updated_at->format('F j, Y') }}</time></span>
				@endif
			</div>

			@if($toc->count() > 1)
			<details class="ne-toc-mobile d-lg-none">
				<summary>Table of Contents</summary>
				<ul class="ne-toc">
					@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
				</ul>
			</details>
			@endif

			@if($news->t('lead'))
				<p class="ne-lead">{{ $news->t('lead') }}</p>
			@endif

			@forelse($news->sections as $section)
				@include('news.section', ['section' => $section])
			@empty
				{{-- Articles created before News Explorer --}}
				<div class="ne-section">{!! $news->t('content') !!}</div>
			@endforelse

			@if($news->hasAuthor())
			<section class="ne-author" aria-label="Author">
				@if($news->author_picture)
					<img src="{{ asset('news/'.$news->author_picture) }}" alt="{{ $news->author_name }}">
				@endif
				<div>
					<p class="ne-author-name">{{ $news->author_name }}</p>
					@if($news->t('author_role'))<div class="ne-author-role">{{ $news->t('author_role') }}</div>@endif
					@if($news->t('author_bio'))<p class="ne-author-bio">{{ $news->t('author_bio') }}</p>@endif
				</div>
			</section>
			@endif
		</article>

		<div class="col-lg-4">
			<aside class="ne-aside">
				@if($toc->count() > 1)
				<div class="ne-box d-none d-lg-block">
					<div class="ne-box-title">Table of Contents</div>
					<ul class="ne-toc" id="ne-toc">
						@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
					</ul>
				</div>
				@endif
				<div class="ne-box">
					<div class="ne-box-title">Share</div>
					<div class="ne-share">
						<a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
						<a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
						<a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fab fa-twitter"></i></a>
						<a href="mailto:?subject={{ rawurlencode($news->t('title')) }}&body={{ $shareUrl }}" aria-label="E-Mail"><i class="fas fa-envelope"></i></a>
						<button type="button" id="ne-copy-link" aria-label="Copy link" title="Copy link"><i class="fas fa-link"></i></button>
					</div>
				</div>
			</aside>
		</div>
	</div>

	@if($related->isNotEmpty())
	<section class="ne-related">
		<h2>Related News</h2>
		<div class="row g-4">
			@foreach($related as $item)
				<div class="col-md-6 col-lg-4">@include('news.card', ['item' => $item])</div>
			@endforeach
		</div>
	</section>
	@endif

	<div class="text-center mt-5">
		<a href="{{  route('news-explorer') }}" class="contact-us-outline">Explore all news</a>
	</div>
</main>
@endsection

@section('scripts')
<script>
	// Copy link
	document.getElementById('ne-copy-link')?.addEventListener('click', function () {
		navigator.clipboard?.writeText(window.location.href).then(() => {
			this.innerHTML = '<i class="fas fa-check"></i>';
			setTimeout(() => this.innerHTML = '<i class="fas fa-link"></i>', 1800);
		});
	});

	// Highlight the current section in the table of contents
	(function () {
		const links = document.querySelectorAll('#ne-toc a');
		if (!links.length || !('IntersectionObserver' in window)) return;
		const byId = {};
		links.forEach(a => byId[a.getAttribute('href').slice(1)] = a);
		const observer = new IntersectionObserver(entries => {
			entries.forEach(e => {
				if (e.isIntersecting) {
					links.forEach(a => a.classList.remove('active'));
					byId[e.target.id]?.classList.add('active');
				}
			});
		}, { rootMargin: '0px 0px -70% 0px' });
		Object.keys(byId).forEach(id => { const el = document.getElementById(id); if (el) observer.observe(el); });
	})();
</script>
@endsection
