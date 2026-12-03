@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage('Calculator Result', null),
	Schema::breadcrumbs(['Calculator' => route('calculator'), 'Result' => null]),
) }}
@endpush

@section('title')Your Doctoral Chances | Promotionsberatung.net @endsection
@section('description', 'Your result from the Promotionsberatung.net doctoral chances calculator.')
@section('og_card', 'calculator')

@section('css')
<style type="text/css">
.button-container{
	margin-top:40px;
}
.content h4{
	font-weight: bold;
}
.content p{
	padding:10px 0;
}
</style>

@endsection

@section('content')

<div class="container-fluid" style="padding:40px;min-height: 80vh;">
	<div class="row">
		<div class="col-md-4"></div>
		<div class="col-md-4 content">
			<h4 class="text-center">{{Session::get('data')['result_heading']}}</h4>
			<p>{{Session::get('data')['result_message1']}}</p>
			<p>{{Session::get('data')['result_message2']}}</p>
			<div class="row text-center">
				<div class="col-12">
					<hr>
				</div>
				<div class="col-6">
					<a class="contact-us d-inline-block" href="{{route('contact')}}">{{$texts[0]->text}}</a>
				</div>
				<div class="col-6">
					<a href="{{route('calculator')}}">
						<button class="contact-us-outline">{{$texts[1]->text}}</button>
					</a>
				</div>
			</div>
		</div>
		<div class="col-md-4"></div>
	</div>
</div>

@endsection

@section('scripts')

@endsection