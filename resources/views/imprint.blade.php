@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage('Imprint', 'Imprint', 'AboutPage', ['about' => ['@id' => Schema::id('organization')]]),
	Schema::breadcrumbs(['Imprint' => null]),
) }}
@endpush

@section('title') Imprint

@endsection

@section('description', 'Imprint and legal information of Promotionsberatung.net.')

@section('css')
<style type="text/css">
	.slider-outer{
		display: flex;
		justify-content: center;
		align-items: center;
	}
	.slider-inner{
		margin:0 -15px;
		border-radius:100%;
		display: flex;
		align-items: center;
		justify-content: center;
		cursor:pointer;
		text-decoration: none;
	}
	.not-active-slide{
		width:160px;
		height: 160px;
		transition: 0.5s;
	}
	.active-slide{
		z-index: 100;
		width:250px;
		height: 250px;
		transition: 0.5s;
	}
	.display-none{
		display: none;
	}
	.main-container{
		padding:30px;
		min-height:80vh;
	}
	
</style>
@endsection

@section('content')
<img src="/images/imprint.webp" />
<div class="container-fluid">
	<div class="row">
		<div class="col-md-8 offset-md-2 main-container">
			<div class="content" id="germany-content">
				<div>{!! $text !!}</div>
			</div>
		</div>
	</div>
</div>
@endsection