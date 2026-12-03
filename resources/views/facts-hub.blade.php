@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($meta->title ?: 'Facts Hub', $meta->description, 'CollectionPage', [
		'mainEntity' => Schema::itemList($facts, fn ($item) => $item->t('title'), fn ($item) => $item->url(), $facts->firstItem() ?? 1),
	], 'en'),
	Schema::breadcrumbs(['Facts Hub' => null]),
) }}
@endpush

@section('title'){{ $meta->title }}@endsection

@section('description'){{ $meta?->description ?: 'Facts and background information about doctoral studies: admission, requirements, degrees and recognition.' }}@endsection
@section('og_card', 'facts')

@section('css')
<link rel="stylesheet" href="{{ asset('css/listing.css') }}">
@endsection

@section('content')
@include('partials.listing-page', [
	'title' => 'Facts Hub',
	'intro' => 'Key facts, figures and background on doctoral studies – clearly explained.',
	'banner' => 'images/facts-banner.webp',
	'imageDir' => 'facts',
	'items' => $facts,
	'emptyText' => 'No facts yet.',
])
@endsection
