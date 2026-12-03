@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($fact->t('title'), $fact->excerpt(160), 'WebPage', ['mainEntity' => ['@id' => $fact->url() . '#article']], 'en'),
	Schema::article($fact, 'Article', 'facts'),
	Schema::breadcrumbs(['Facts Hub' => route('facts-hub'), $fact->t('title') => null]),
) }}
@endpush

@php
	$toc = $fact->tableOfContents();
	$shareUrl = urlencode(url()->current());
	$shareTitle = urlencode($fact->t('title'));
@endphp

@section('title'){{ $fact->t('title') }} | Promotionsberatung.net @endsection

@section('description'){{ $fact->excerpt(160) }}@endsection
@section('og_type', 'article')
@section('og_title'){{ $fact->t('title') }}@endsection
@if($fact->picture)
@section('og_image', asset('facts/'.$fact->picture))
@endif

@section('meta')
<link rel="canonical" href="{{ url()->current() }}">
<meta property="article:published_time" content="{{ $fact->publishedDate()->toIso8601String() }}">
@if(!$fact->is_published || $fact->publishedDate()->isFuture())<meta name="robots" content="noindex">@endif
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/facts.css') }}">
@endsection

@section('content')
<main class="container fh-page">
	@if(!$fact->is_published || $fact->publishedDate()->isFuture())
		<div class="fh-draft-banner">Preview – this article is not published yet.
			<a href="{{ route('edit-single-fact', $fact->id) }}">Edit</a></div>
	@endif

	<nav class="fh-breadcrumb" aria-label="breadcrumb">
		<a href="{{ route('welcome') }}">Home</a><span class="sep">›</span>
		<a href="{{ route('facts-hub') }}">Facts Hub</a><span class="sep">›</span>
		<span>{{ \Illuminate\Support\Str::limit($fact->t('title'), 50) }}</span>
	</nav>

	<img src="{{ asset('facts/'.$fact->picture) }}" class="fh-hero" alt="{{ $fact->t('picture_alt') ?: $fact->t('title') }}">

	<div class="row g-5">
		<article class="col-lg-8 fh-article">
			<h1 class="fh-title">{{ $fact->t('title') }}</h1>

			<div class="fh-meta">
				@if($fact->category)<span class="badge-cat">{{ $fact->category->name_en }}</span>@endif
				<span><i class="far fa-clock"></i> {{ $fact->readingTime() }} min.</span>
				<span>Published on <time datetime="{{ $fact->publishedDate()->toDateString() }}">{{ $fact->publishedDate()->format('F j, Y') }}</time></span>
				@if($fact->wasUpdatedAfterPublishing())
					<span>Updated on <time datetime="{{ $fact->updated_at->toDateString() }}">{{ $fact->updated_at->format('F j, Y') }}</time></span>
				@endif
			</div>

			@if($toc->count() > 1)
			<details class="fh-toc-mobile d-lg-none">
				<summary>Table of Contents</summary>
				<ul class="fh-toc">
					@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
				</ul>
			</details>
			@endif

			@if($fact->t('lead'))
				<p class="fh-lead">{{ $fact->t('lead') }}</p>
			@endif

			@foreach($fact->sections as $section)
				@include('facts.section', ['section' => $section])
			@endforeach

			@if($fact->hasAuthor())
			<section class="fh-author" aria-label="Author">
				@if($fact->author_picture)
					<img src="{{ asset('facts/'.$fact->author_picture) }}" alt="{{ $fact->author_name }}">
				@endif
				<div>
					<p class="fh-author-name">{{ $fact->author_name }}</p>
					@if($fact->t('author_role'))<div class="fh-author-role">{{ $fact->t('author_role') }}</div>@endif
					@if($fact->t('author_bio'))<p class="fh-author-bio">{{ $fact->t('author_bio') }}</p>@endif
				</div>
			</section>
			@endif
		</article>

		<div class="col-lg-4">
			<aside class="fh-aside">
				@if($toc->count() > 1)
				<div class="fh-box d-none d-lg-block">
					<div class="fh-box-title">Table of Contents</div>
					<ul class="fh-toc" id="fh-toc">
						@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
					</ul>
				</div>
				@endif
				<div class="fh-box">
					<div class="fh-box-title">Share</div>
					<div class="fh-share">
						<a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
						<a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
						<a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fab fa-twitter"></i></a>
						<a href="mailto:?subject={{ rawurlencode($fact->t('title')) }}&body={{ $shareUrl }}" aria-label="E-Mail"><i class="fas fa-envelope"></i></a>
						<button type="button" id="fh-copy-link" aria-label="Copy link" title="Copy link"><i class="fas fa-link"></i></button>
					</div>
				</div>
			</aside>
		</div>
	</div>

	@if($related->isNotEmpty())
	<section class="fh-related">
		<h2>Related Facts</h2>
		<div class="row g-4">
			@foreach($related as $item)
				<div class="col-md-6 col-lg-4">@include('facts.card', ['item' => $item])</div>
			@endforeach
		</div>
	</section>
	@endif

	<div class="text-center mt-5">
		<a href="{{  route('facts-hub') }}" class="contact-us-outline">Explore all facts</a>
	</div>
</main>
@endsection

@section('scripts')
<script>
	// Copy link
	document.getElementById('fh-copy-link')?.addEventListener('click', function () {
		navigator.clipboard?.writeText(window.location.href).then(() => {
			this.innerHTML = '<i class="fas fa-check"></i>';
			setTimeout(() => this.innerHTML = '<i class="fas fa-link"></i>', 1800);
		});
	});

	// Highlight the current section in the table of contents
	(function () {
		const links = document.querySelectorAll('#fh-toc a');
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
