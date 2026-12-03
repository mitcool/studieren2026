{{-- Renders one Press Releases section on the public article page. --}}
@switch($section->type)

	@case('text')
		<section class="pr-section">
			@if($section->t('heading'))<h2 id="{{ $section->anchor() }}">{{ $section->t('heading') }}</h2>@endif
			{!! $section->t('body') !!}
		</section>
		@break

	@case('image')
		@if($section->image)
		<figure class="pr-figure">
			<img src="{{ asset('press-release-images/'.$section->image) }}" alt="{{ $section->t('image_alt') }}" loading="lazy">
			@if($section->t('caption'))<figcaption>{{ $section->t('caption') }}</figcaption>@endif
		</figure>
		@endif
		@break

	@case('image_text')
		<section class="pr-image-text {{ ($section->settings['image_position'] ?? 'left') === 'right' ? 'image-right' : '' }}">
			@if($section->image)
			<figure class="pr-image-text-media m-0">
				<img src="{{ asset('press-release-images/'.$section->image) }}" alt="{{ $section->t('image_alt') }}" loading="lazy">
				@if($section->t('caption'))<figcaption class="small text-muted mt-2">{{ $section->t('caption') }}</figcaption>@endif
			</figure>
			@endif
			<div>
				@if($section->t('heading'))<h2 id="{{ $section->anchor() }}">{{ $section->t('heading') }}</h2>@endif
				{!! $section->t('body') !!}
			</div>
		</section>
		@break

	@case('quote')
		<blockquote class="pr-quote">
			<p>{{ $section->t('body') }}</p>
			@if($section->t('caption'))<cite>— {{ $section->t('caption') }}</cite>@endif
		</blockquote>
		@break

	@case('video')
		@if($section->embedUrl())
		<figure class="pr-figure">
			<div class="pr-video">
				<iframe src="{{ $section->embedUrl() }}" title="{{ $section->t('caption') ?: 'Video' }}" loading="lazy"
					allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
			</div>
			@if($section->t('caption'))<figcaption>{{ $section->t('caption') }}</figcaption>@endif
		</figure>
		@endif
		@break

	@case('gallery')
		@if(!empty($section->settings['images']))
		<figure class="pr-figure">
			@if($section->t('heading'))<h3 class="h5 fw-bold mb-3">{{ $section->t('heading') }}</h3>@endif
			<div class="pr-gallery">
				@foreach($section->settings['images'] as $img)
					<a href="{{ asset('press-release-images/'.$img['file']) }}" target="_blank" rel="noopener">
						<img src="{{ asset('press-release-images/'.$img['file']) }}" alt="{{ $img['alt'] ?? '' }}" loading="lazy">
					</a>
				@endforeach
			</div>
			@if($section->t('caption'))<figcaption>{{ $section->t('caption') }}</figcaption>@endif
		</figure>
		@endif
		@break

	@case('cta')
		<aside class="pr-cta">
			@if($section->t('heading'))<h3>{{ $section->t('heading') }}</h3>@endif
			@if($section->t('body'))<p>{{ $section->t('body') }}</p>@endif
			@if($section->setting('button_label') && !empty($section->settings['button_url']))
				<a href="{{ $section->settings['button_url'] }}" class="contact-us">{{ $section->setting('button_label') }}</a>
			@endif
		</aside>
		@break

@endswitch
