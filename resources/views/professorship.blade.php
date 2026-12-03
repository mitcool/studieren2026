@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage(Schema::locale() == 'de' ? $meta->title_de : $meta->title, Schema::locale() == 'de' ? $meta->description_de : $meta->description),
	Schema::breadcrumbs([(Schema::locale() == 'de' ? $meta->title_de : $meta->title) => null]),
) }}
@endpush

@section('title'){{Session::get('locale')=='de' ? $meta->title_de : $meta->title}}

@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Wie wird man Professor an einer Hochschule? Die Wege zur Professur, die Voraussetzungen und die Rolle der Promotion.' : 'How do you become a professor at a university? The paths to a professorship, the requirements and the role of the doctorate.') }}@endsection
@section('og_card', 'professorship')

@section('content')

<div class="container-fluid p-0 m-0 relative-container">
	<img src="{{asset('images/professorship-bgn.png')}}" class="w-100">
	<div class="absolute-content-left w-25 text-white">
		<h3>{{ $texts[0]->text }}</h3>
		<p>{{ $texts[1]->text }}</p>
	</div>
</div>

<div class="container-fluid p-3">
	<div class="row">
		<div class="col-md-6 offset-md-3">
			{!!$texts[2]->text!!}			
		</div>
	</div>
	
</div>
@endsection