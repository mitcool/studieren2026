<article class="pr-card {{ !empty($featured) ? 'featured' : '' }}">
	<img src="{{ asset('press-release-images/'.$item->picture) }}" class="pr-card-img" alt="{{ $item->t('picture_alt') ?: $item->t('title') }}" loading="lazy">
	<div class="pr-card-body">
		<div class="pr-card-meta">
			@if($item->category){{ $item->category->name_en }} · @endif
			<time datetime="{{ $item->publishedDate()->toDateString() }}">{{ $item->publishedDate()->format('d M Y') }}</time>
		</div>
		<h3 class="pr-card-title"><a href="{{ $item->url() }}">{{ $item->t('title') }}</a></h3>
		<p class="pr-card-excerpt">{{ $item->excerpt(!empty($featured) ? 260 : 150) }}</p>
		<span class="pr-read-more">Read more &rarr;</span>
	</div>
</article>
