@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage($meta?->title ?: 'Calculator', $meta?->description, 'WebPage', [
		'mainEntity' => ['@id' => url()->current() . '#app'],
	]),
	[
		'@type' => 'WebApplication',
		'@id' => url()->current() . '#app',
		'name' => $meta?->title ?: 'Doctorate Chances Calculator',
		'url' => url()->current(),
		'applicationCategory' => 'EducationalApplication',
		'operatingSystem' => 'Any',
		'browserRequirements' => 'Requires JavaScript',
		'isAccessibleForFree' => true,
		'provider' => ['@id' => Schema::id('organization')],
	],
	Schema::breadcrumbs([($meta?->title ?: 'Calculator') => null]),
) }}
@endpush

@section('title'){{ $meta?->title }}

@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Ist eine Promotion für Sie realistisch? Beantworten Sie ein paar Fragen und prüfen Sie Ihre Chancen und Möglichkeiten.' : 'Is a doctorate a realistic option for you? Answer a few questions and check your chances and possibilities.') }}@endsection
@section('og_card', 'calculator')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('css/calculator.css')}}">
@endsection

@section('content')
<div id="main_container" class="container">
	<div class="col-md-12 progress-container">
		<div class="progress-bar"></div>
	</div>
	<h1 id="chance_heading" class="my-5 text-center fw-bold">{{$texts[0]->text}}</h1>
	<form id="chance_form" action="{{route('check-chances')}}" method="POST">
	{{csrf_field()}}
		<div class="row display-flex" id="degrees_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				@foreach($degrees as $d)
				<label class="checkbox-container">
				  	<span class="ml-2">{{ $d->name_de }}</span>
				  	<input id="degree{{$d->id}}" type="checkbox" name="degrees[]" value="{{$d->id}}">
				  	<span class="checkmark"></span>
				</label>
				@endforeach
			</div>
			<div class="col-md-3"></div>
		</div>

		<div class="row display-none" id="avg_mark_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				@foreach($marks as $marks)
				<label class="checkbox-container">
				  	<span class="ml-2">{{$marks}}</span>
				  	<input type="checkbox" name="avg_mark">
				  	<span class="checkmark"></span>
				</label>
				@endforeach
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="specialty_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				@foreach($programs as $program)
				<label class="checkbox-container">
				  	<span class="ml-2">{{ $program->name_de }}</span>
				  	<input type="checkbox" name="specialty">
				  	<span class="checkmark"></span>
				</label>
				@endforeach
				<div class="specialty-comment-div input-disabled">
					<input class="pb-3 mt-3" type="text" name="specialty_comment" placeholder="{{$texts[12]->text}}" disabled>
				</div>
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="language_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<label class="checkbox-container">
				  	<span class="ml-2">{{$texts[1]->text}}</span>
				  	<input type="checkbox" name="language[]" value="1">
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{$texts[2]->text}}</span>
				  	<input type="checkbox" name="language[]" value="2">
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{$texts[3]->text}}</span>
				  	<input type="checkbox" name="language[]" value="3">
				  	<span class="checkmark"></span>
				</label>
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="experience_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<label class="checkbox-container">
				  	<span class="ml-2">{{$texts[4]->text}}</span>
				  	<input id="higher_education" type="checkbox" name="experience[]" value="1">
				  	<input id="higher_experience" class="pb-3 mt-3" type="number" name="experience_years[]"  placeholder="{{$texts[13]->text}}" disabled>
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{$texts[5]->text}}</span>
				  	<input id="further_education" type="checkbox" name="experience[]" value="2">
				  	<input id="further_experience" class="pb-3 mt-3" type="number" name="experience_years[]"  placeholder="{{$texts[13]->text}}" disabled>
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">Nein</span>
				  	<input id="no_education" type="checkbox" name="experience[]" value="No">
				  	<span class="checkmark"></span>
				</label>
				
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="references_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				
				<label class="checkbox-container">
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'Ja' : 'Yes'}}</span>
				  	<input type="checkbox" name="references" value="Yes">
				  	<input class="pb-3 mt-3" type="number" name="references_count" placeholder="{{Session::get('locale')== 'de' ? 'View Viele' : 'How many?'}}" disabled>
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'Nein' : 'No'}}</span>
				  	<input type="checkbox" name="references" value="No">
				  	<span class="checkmark"></span>
				</label>
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="publications_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				<label class="checkbox-container">	
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'Ja' : 'Nein'}}</span>
				  	<input type="checkbox" name="publications" value="Yes">
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
					<div class="row">
						<div class="col-lg-6">
							<span class="fs-18px ml-2 pl-2">{{$texts[6]->text}}</span>
							<input id="peer_paper" type="checkbox" name="publication_names[]" value="1" disabled>
					  		<span class="checkmark publication-check"></span>
						</div>
					  	<div class="col-lg-6">
					  		
					  		<input id="peer_count" class="fs-18px" type="number" name="publication_counts[]" placeholder="{{$texts[14]->text}}" disabled>
					  		
					  	</div>
					</div>
				</label>
				<label class="checkbox-container">
					<div class="row">
						<div class="col-lg-6">
							<span class="fs-18px ml-2 pl-2">{{$texts[7]->text}}</span>
					  		<input id="regular_paper" type="checkbox" name="publication_names[]" value="2" disabled>
					  		<span class="checkmark publication-check"></span>
						</div>
					  	<div class="col-lg-6">
					  		<input id="regular_count" class="fs-18px" type="number" name="publication_counts[]" placeholder="{{Session::get('locale')== 'de' ? 'View Viele' : 'How many?'}}" disabled>
					  	</div>
					</div>
				</label>
				<label class="checkbox-container">
					<div class="row">
						<div class="col-lg-6">
						  	<span class="fs-18px ml-2 pl-2">{{$texts[8]->text}}</span>
						  	<input id="conference_paper" type="checkbox" name="publication_names[]" value="3" disabled>
						  	<span class="checkmark publication-check"></span>
					  	</div>
					  	<div class="col-lg-6">
					  		<input id="conference_count" class="fs-18px" type="number" name="publication_counts[]" placeholder="{{Session::get('locale')== 'de' ? 'View Viele' : 'How many?'}}" disabled>
					  	</div>
					</div>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'Nein' : 'No'}}</span>
				  	<input type="checkbox" name="publications" value="No">
				  	<span class="checkmark"></span>
				</label>
			</div>
			<div class="col-md-3"></div>
		</div>
		<div class="row display-none" id="workshops_row">
			<div class="col-md-3"></div>
			<div class="col-md-6">
				
				<label class="checkbox-container">
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'No' : 'Yes'}}</span>
				  	<input type="checkbox" name="workshops" value="Yes">
				  	<input class="pb-3 mt-3" type="number" name="workshops_count" placeholder="{{Session::get('locale')== 'de' ? 'View Viele' : 'How many?'}}" disabled>
				  	<span class="checkmark"></span>
				</label>
				<label class="checkbox-container">
				  	<span class="ml-2">{{Session::get('locale')=='de' ? 'Nein' : 'No'}}</span>
				  	<input type="checkbox" name="workshops" value="No">
				  	<span class="checkmark"></span>
				</label>
			</div>
			<div class="col-md-3"></div>
		</div>
	</form>

	<div class="row">
		<div class="col-md-8 offset-md-2">
			<div id="btn_row" class="row my-5">
				<div class="col-6 text-center prev-div-degrees">
					<a class="btn btn-light prev-btn-degrees" href="{{route('welcome')}}">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-marks display-none">
					<a class="btn btn-light prev-btn-marks" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-specialty display-none">
					<a class="btn btn-light prev-btn-specialty" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-language display-none">
					<a class="btn btn-light prev-btn-language" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-experience display-none">
					<a class="btn btn-light prev-btn-experience" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-references display-none">
					<a class="btn btn-light prev-btn-references" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-publications display-none">
					<a class="btn btn-light prev-btn-publications" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center prev-div-workshops display-none">
					<a class="btn btn-light prev-btn-workshops" href="javascript:void(0)">{{$texts[9]->text}}</a>
				</div>
				<div class="col-6 text-center next-div-degrees">
					<button class="btn btn-dark next-btn-degrees" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-marks display-none">
					<button class="btn btn-dark next-btn-marks" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-specialty display-none">
					<button class="btn btn-dark next-btn-specialty" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-language display-none">
					<button class="btn btn-dark next-btn-language" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-experience display-none">
					<button class="btn btn-dark next-btn-experience" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-references display-none">
					<button class="btn btn-dark next-btn-references" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-publications display-none">
					<button class="btn btn-dark next-btn-publications" type="button">{{$texts[10]->text}}</button>
				</div>
				<div class="col-6 text-center next-div-workshops display-none">
					<button class="btn btn-dark next-btn-workshops" type="submit" form="chance_form">{{$texts[11]->text}}</button>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scripts')
	<script src="{{asset('js/calculator.js')}}"></script>
@endsection