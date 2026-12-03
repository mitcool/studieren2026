@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage('Terms of Use', Schema::locale() == 'de' ? $meta?->description_de : $meta?->description),
	Schema::breadcrumbs(['Terms of Use' => null]),
) }}
@endpush

@section('title'){{ (Session::get('locale')=='de' ? $meta?->title_de : $meta?->title) ?: 'Terms of Use | Promotionsberatung.net' }}@endsection
@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Nutzungsbedingungen von Promotionsberatung.net.' : 'Terms of use of Promotionsberatung.net.') }}@endsection

@section('css')
<style type="text/css">
	.main-container{
		padding:40px;
		min-height:80vh;
	}
</style>
@endsection
@section("content")

{{-- All the pages are formatted with the editor --}}
<div class="container main-container">
	<div>{!! $text !!}</div>
</div>

@endsection