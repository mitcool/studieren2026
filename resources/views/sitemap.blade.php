<?php echo '<?xml version="1.0" encoding="UTF-8" ?>' ?>

@php($base = 'https://www.promotionsberatung.net')
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

	@foreach($pages as $page)
	<url>
		<loc>{{ rtrim($base.route($page['route'], [], false), '/') ?: $base }}</loc>
		<changefreq>weekly</changefreq>
		<priority>{{ $page['priority'] }}</priority>
	</url>
	@endforeach

	@foreach($programs as $program)
	<url>
		<loc>{{ $base.route('program', $program->slug, false) }}</loc>
		<changefreq>weekly</changefreq>
		<priority>0.9</priority>
	</url>
	@endforeach

	@foreach($news as $n)
	<url>
		<loc>{{ $base.route('single-news', $n->slug, false) }}</loc>
		<lastmod>{{ \Carbon\Carbon::parse($n->updated_at ?? $n->published_at)->toDateString() }}</lastmod>
		<changefreq>weekly</changefreq>
		<priority>0.6</priority>
	</url>
	@endforeach

	@foreach($facts as $f)
	<url>
		<loc>{{ $base.route('single-fact', $f->slug, false) }}</loc>
		<lastmod>{{ \Carbon\Carbon::parse($f->updated_at ?? $f->published_at)->toDateString() }}</lastmod>
		<changefreq>weekly</changefreq>
		<priority>0.6</priority>
	</url>
	@endforeach

	@foreach($press_releases as $p)
	<url>
		<loc>{{ $base.route('single-press-release', $p->slug, false) }}</loc>
		<lastmod>{{ \Carbon\Carbon::parse($p->updated_at ?? $p->published_at)->toDateString() }}</lastmod>
		<changefreq>weekly</changefreq>
		<priority>0.6</priority>
	</url>
	@endforeach

</urlset>
