@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($meta->title ?: 'Press Releases', $meta->description, 'CollectionPage', [
		'mainEntity' => Schema::itemList($releases, fn ($item) => $item->t('title'), fn ($item) => $item->url(), $releases->firstItem() ?? 1),
	], 'en'),
	Schema::breadcrumbs(['Press Releases' => null]),
) }}
@endpush

@section('title'){{ $meta->title }}@endsection

@section('description'){{ $meta?->description ?: 'Official press releases from Promotionsberatung.net.' }}@endsection
@section('og_card', 'press')

@section('css')
<link rel="stylesheet" href="{{ asset('css/listing.css') }}">
@endsection

@section('content')
@include('partials.listing-page', [
	'title' => 'Press Releases',
	'intro' => 'Official announcements and news from Promotionsberatung.net.',
	'banner' => 'images/press-banner.webp',
	'imageDir' => 'press-release-images',
	'items' => $releases,
	'emptyText' => 'No press releases yet.',
])
@endsection
