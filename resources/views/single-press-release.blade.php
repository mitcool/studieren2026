@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($release->t('title'), $release->excerpt(160), 'WebPage', ['mainEntity' => ['@id' => $release->url() . '#article']], 'en'),
	Schema::article($release, 'NewsArticle', 'press-release-images'),
	Schema::breadcrumbs(['Press Releases' => route('press-releases'), $release->t('title') => null]),
) }}
@endpush

@php
	$toc = $release->tableOfContents();
	$shareUrl = urlencode(url()->current());
	$shareTitle = urlencode($release->t('title'));
@endphp

@section('title'){{ $release->t('title') }} | Promotionsberatung.net @endsection

@section('description'){{ $release->excerpt(160) }}@endsection
@section('og_type', 'article')
@section('og_title'){{ $release->t('title') }}@endsection
@if($release->picture)
@section('og_image', asset('press-release-images/'.$release->picture))
@endif

@section('meta')
<link rel="canonical" href="{{ url()->current() }}">
<meta property="article:published_time" content="{{ $release->publishedDate()->toIso8601String() }}">
@if(!$release->is_published || $release->publishedDate()->isFuture())<meta name="robots" content="noindex">@endif
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/press-releases.css') }}">
@endsection

@section('content')
<main class="container pr-page">
	@if(!$release->is_published || $release->publishedDate()->isFuture())
		<div class="pr-draft-banner">Preview – this press release is not published yet.
			<a href="{{ route('edit-single-press-release', $release->id) }}">Edit</a></div>
	@endif

	<nav class="pr-breadcrumb" aria-label="breadcrumb">
		<a href="{{ route('welcome') }}">Home</a><span class="sep">›</span>
		<a href="{{ route('press-releases') }}">Press Releases</a><span class="sep">›</span>
		<span>{{ \Illuminate\Support\Str::limit($release->t('title'), 50) }}</span>
	</nav>

	<img src="{{ asset('press-release-images/'.$release->picture) }}" class="pr-hero" alt="{{ $release->t('picture_alt') ?: $release->t('title') }}">

	<div class="row g-5">
		<article class="col-lg-8 pr-article">
			<h1 class="pr-title">{{ $release->t('title') }}</h1>

			<div class="pr-meta">
				@if($release->category)<span class="badge-cat">{{ $release->category->name_en }}</span>@endif
				<span><i class="far fa-clock"></i> {{ $release->readingTime() }} min.</span>
				<span>Published on <time datetime="{{ $release->publishedDate()->toDateString() }}">{{ $release->publishedDate()->format('F j, Y') }}</time></span>
				@if($release->wasUpdatedAfterPublishing())
					<span>Updated on <time datetime="{{ $release->updated_at->toDateString() }}">{{ $release->updated_at->format('F j, Y') }}</time></span>
				@endif
			</div>

			@if($toc->count() > 1)
			<details class="pr-toc-mobile d-lg-none">
				<summary>Table of Contents</summary>
				<ul class="pr-toc">
					@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
				</ul>
			</details>
			@endif

			@if($release->t('lead'))
				<p class="pr-lead">{{ $release->t('lead') }}</p>
			@endif

			@foreach($release->sections as $section)
				@include('press-releases.section', ['section' => $section])
			@endforeach

			@if($release->hasAuthor())
			<section class="pr-author" aria-label="Author">
				@if($release->author_picture)
					<img src="{{ asset('press-release-images/'.$release->author_picture) }}" alt="{{ $release->author_name }}">
				@endif
				<div>
					<p class="pr-author-name">{{ $release->author_name }}</p>
					@if($release->t('author_role'))<div class="pr-author-role">{{ $release->t('author_role') }}</div>@endif
					@if($release->t('author_bio'))<p class="pr-author-bio">{{ $release->t('author_bio') }}</p>@endif
				</div>
			</section>
			@endif
		</article>

		<div class="col-lg-4">
			<aside class="pr-aside">
				@if($toc->count() > 1)
				<div class="pr-box d-none d-lg-block">
					<div class="pr-box-title">Table of Contents</div>
					<ul class="pr-toc" id="pr-toc">
						@foreach($toc as $item)<li><a href="#{{ $item->anchor() }}">{{ $item->t('heading') }}</a></li>@endforeach
					</ul>
				</div>
				@endif
				<div class="pr-box">
					<div class="pr-box-title">Share</div>
					<div class="pr-share">
						<a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
						<a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
						<a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fab fa-twitter"></i></a>
						<a href="mailto:?subject={{ rawurlencode($release->t('title')) }}&body={{ $shareUrl }}" aria-label="E-Mail"><i class="fas fa-envelope"></i></a>
						<button type="button" id="pr-copy-link" aria-label="Copy link" title="Copy link"><i class="fas fa-link"></i></button>
					</div>
				</div>
			</aside>
		</div>
	</div>

	@if($related->isNotEmpty())
	<section class="pr-related">
		<h2>Related Press Releases</h2>
		<div class="row g-4">
			@foreach($related as $item)
				<div class="col-md-6 col-lg-4">@include('press-releases.card', ['item' => $item])</div>
			@endforeach
		</div>
	</section>
	@endif

	<div class="text-center mt-5">
		<a href="{{  route('press-releases') }}" class="contact-us-outline">Explore all press releases</a>
	</div>
</main>
@endsection

@section('scripts')
<script>
	// Copy link
	document.getElementById('pr-copy-link')?.addEventListener('click', function () {
		navigator.clipboard?.writeText(window.location.href).then(() => {
			this.innerHTML = '<i class="fas fa-check"></i>';
			setTimeout(() => this.innerHTML = '<i class="fas fa-link"></i>', 1800);
		});
	});

	// Highlight the current section in the table of contents
	(function () {
		const links = document.querySelectorAll('#pr-toc a');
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
