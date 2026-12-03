@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($meta->title ?: 'News Explorer', $meta->description, 'CollectionPage', [
		'mainEntity' => Schema::itemList($news, fn ($item) => $item->t('title'), fn ($item) => $item->url(), $news->firstItem() ?? 1),
	], 'en'),
	Schema::breadcrumbs(['News Explorer' => null]),
) }}
@endpush

@section('title'){{ $meta->title }}@endsection

@section('description'){{ $meta?->description ?: 'News and articles about doctoral degrees, doctoral programs and studying for a doctorate.' }}@endsection
@section('og_card', 'news')

@section('css')
<link rel="stylesheet" href="{{ asset('css/listing.css') }}">
@endsection

@section('content')
@include('partials.listing-page', [
	'title' => 'News Explorer',
	'intro' => 'Current developments, background stories and news about doctoral studies – first-hand.',
	'banner' => 'images/news-banner.webp',
	'imageDir' => 'news',
	'items' => $news,
	'emptyText' => 'No news yet.',
])
@endsection
