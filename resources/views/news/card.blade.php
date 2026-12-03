<article class="ne-card {{ !empty($featured) ? 'featured' : '' }}">
	<img src="{{ asset('news/'.$item->picture) }}" class="ne-card-img" alt="{{ $item->t('picture_alt') ?: $item->t('title') }}" loading="lazy">
	<div class="ne-card-body">
		<div class="ne-card-meta">
			@if($item->category){{ $item->category->name_en }} · @endif
			<time datetime="{{ $item->publishedDate()->toDateString() }}">{{ $item->publishedDate()->format('d M Y') }}</time>
		</div>
		<h3 class="ne-card-title"><a href="{{ $item->url() }}">{{ $item->t('title') }}</a></h3>
		<p class="ne-card-excerpt">{{ $item->excerpt(!empty($featured) ? 260 : 150) }}</p>
		<span class="ne-read-more">Read more &rarr;</span>
	</div>
</article>
