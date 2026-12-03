@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage(Schema::locale() == 'de' ? $program->name_de : $program->name_en, Schema::locale() == 'de' ? $program->short_description_de : $program->short_description_en, 'WebPage', [
		'mainEntity' => ['@id' => route('program', $program->slug) . '#service'],
	]),
	Schema::program($program),
	Schema::breadcrumbs(['Doctoral Programs' => route('programs'), (Schema::locale() == 'de' ? $program->name_de : $program->name_en) => null]),
) }}
@endpush

@section('title'){{Session::get('locale')=='de' ? $program->name_de : $program->name_en }}@endsection

@section('description'){{ Str::limit(trim(strip_tags(Session::get('locale')=='de' ? $program->short_description_de : $program->short_description_en)), 160) }}@endsection
@if($program->picture)
@section('og_image', asset('images/programs/'.$program->picture))
@endif
@section('css')
<style type="text/css">
	.text-right{
		text-align: right;
	}
	.arrow{
		font-size:1.4rem;
	}
	.arrow a,
	.arrow a:hover{
		color:black;
		text-decoration: none;
	}
	.prev-program-name,
	.next-program-name{
		font-size: 1rem;
	}
</style>
@endsection

@section('content')
<div class="relative-container ">
	<img src="{{asset('images/programs')}}/{{$program->picture}}" class="w-100">
	<div class="w-25 {{$program->text_position=='left' ? 'absolute-content-left' : 'absolute-content-right' }} ">
		<h5 class="fw-bold">{{Session::get('locale')=='de' ? $program->name_de : $program->name_en }}</h5>
		{{ Session::get('locale')=='de' ? $program->short_description_de : $program->short_description_en }}
	</div>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-8 p-3 offset-md-2">

				{!! Session::get('locale')=='de' ? $program->long_description_de : $program->long_description_en !!}

				<div class="row">
					<div class="col-6 arrow">
						<a href="{{route('program',$previous_program->slug)}}">
							&#x2190;&nbsp;<span class="prev-program-name">{{Session::get('locale')=='de'? $previous_program->name_de : $previous_program->name_en}}</span>
						</a>
					</div>	
					<div class="col-6 text-right arrow">
						<a href="{{route('program',$next_program->slug)}}">
							<span class="next-program-name">{{Session::get('locale')=='de'? $next_program->name_de : $next_program->name_en}}</span>&nbsp;&#x2192;
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection