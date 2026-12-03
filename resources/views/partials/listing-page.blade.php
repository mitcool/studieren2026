{{--
	Shared listing layout (banner, centred heading, card grid) used by
	News Explorer, Facts Hub and Press Releases.

	@include('partials.listing-page', [
		'title' => 'News Explorer',
		'intro' => '...',
		'banner' => 'images/news-banner.webp',
		'imageDir' => 'news',
		'items' => $news,
		'categories' => $categories,
		'active_category' => $active_category,
		'emptyText' => 'No news yet.',
	])
--}}
<div class="nx-page">
	<div class="nx-banner">
		<img src="{{ asset($banner) }}" alt="" onerror="this.remove()">
	</div>

	<div class="container">
		<header class="nx-intro">
			<h1>{{ $title }}</h1>
			<span class="nx-rule" aria-hidden="true"></span>
			<p>{{ $intro }}</p>
		</header>

		@if($categories->count() > 1)
		<nav class="nx-filters" aria-label="Categories">
			<a href="{{ url()->current() }}" class="nx-filter {{ !$active_category ? 'active' : '' }}">All</a>
			@foreach($categories as $category)
				<a href="{{ url()->current() }}?category={{ $category->id }}" class="nx-filter {{ $active_category == $category->id ? 'active' : '' }}">{{ $category->name_en }}</a>
			@endforeach
		</nav>
		@endif

		@if($items->isEmpty())
			<p class="nx-empty">{{ $emptyText }}</p>
		@else
			<div class="row g-3 nx-grid">
				@foreach($items as $item)
					<div class="col-md-6 col-lg-4">
						<article class="nx-card">
							<img src="{{ asset($imageDir.'/'.$item->picture) }}" class="nx-card-img" alt="{{ $item->t('picture_alt') ?: $item->t('title') }}" loading="lazy">
							<div class="nx-card-body">
								<h2 class="nx-card-title"><a href="{{ $item->url() }}">{{ $item->t('title') }}</a></h2>
								<span class="nx-card-rule" aria-hidden="true"></span>
								<p class="nx-card-excerpt">{{ $item->excerpt(170) }}</p>
								<span class="nx-read-more">Read More</span>
							</div>
						</article>
					</div>
				@endforeach
			</div>

			<div class="nx-pagination">{{ $items->links('pagination::bootstrap-5') }}</div>
		@endif
	</div>
</div>
