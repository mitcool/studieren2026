@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($meta?->title ?: 'Doctoral Programs', $meta?->description, 'CollectionPage', [
		'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $programs->values()->map(fn ($p, $i) => [
			'@type' => 'ListItem', 'position' => $i + 1, 'item' => Schema::program($p),
		])->all()],
	]),
	Schema::breadcrumbs(['Doctoral Programs' => null]),
) }}
@endpush
@section('title'){{ $meta?->title ?: 'Doctoral Programs | Promotionsberatung.net' }}@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Entdecken Sie unsere Promotionsprogramme – PhD, DBA und weitere Doktortitel – mit Zulassungsvoraussetzungen, Dauer und Ablauf jedes Programms.' : 'Explore our doctoral programs – PhD, DBA and other doctorates – with admission requirements, duration and format for each program.') }}@endsection
@section('og_card', 'programs')
@section('css')
<style type="text/css">
	.program-wrapper{
		opacity:0.8;
		transition: 0.4s;
		cursor: pointer;
	}
	.program-wrapper:hover{
		opacity: 1;
	}
	.program-link,
	.program-link:hover{
		color:black;
		text-decoration: none;
	}
	.padding-30{
		padding:30px;
	}
</style>
@endsection

@section('content')
	{{-- Programs --}}
	<div class="row text-center padding-30">
		<div class="col-md-10 offset-md-1 text-center jumbotron">			
			<h1>{{Session::get('locale')=='de' ? 'Doctoral Programs' : 'Doctoral Programs'}}</h1>
			<div class="row">
				@foreach($programs as $program)
				<div class="col-md-4 p-4">
					<a href="{{route('program',$program->slug)}}" class="program-link">
						<div class="program-wrapper border h-100">
							<img src="{{asset('images/programs')}}/{{$program->picture}}" class="w-100" loading="lazy">
							<h5 class="my-3">{{$program->name_en}}</h5>
						</div>
					</a>
				</div>
				@endforeach
			</div>
		</div>
	</div>

@endsection