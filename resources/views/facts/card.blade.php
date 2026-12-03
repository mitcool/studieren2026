<article class="fh-card {{ !empty($featured) ? 'featured' : '' }}">
	<img src="{{ asset('facts/'.$item->picture) }}" class="fh-card-img" alt="{{ $item->t('picture_alt') ?: $item->t('title') }}" loading="lazy">
	<div class="fh-card-body">
		<div class="fh-card-meta">
			@if($item->category){{ $item->category->name_en }} · @endif
			<time datetime="{{ $item->publishedDate()->toDateString() }}">{{ $item->publishedDate()->format('d M Y') }}</time>
		</div>
		<h3 class="fh-card-title"><a href="{{ $item->url() }}">{{ $item->t('title') }}</a></h3>
		<p class="fh-card-excerpt">{{ $item->excerpt(!empty($featured) ? 260 : 150) }}</p>
		<span class="fh-read-more">Read more &rarr;</span>
	</div>
</article>
