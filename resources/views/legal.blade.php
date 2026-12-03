@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::webPage(Schema::locale() == 'de' ? $meta->title_de : $meta->title, $meta->description),
	Schema::breadcrumbs([(Schema::locale() == 'de' ? $meta->title_de : $meta->title) => null]),
) }}
@endpush

@section('title'){{Session::get('locale')=='de' ? $meta->title_de : $meta->title}}

@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Anerkennung ausländischer Doktortitel in Deutschland, Österreich und der Schweiz: welche Doktorgrade wie geführt werden dürfen.' : 'Recognition of foreign doctoral degrees in Germany, Austria and Switzerland: which doctorates may be used and how.') }}@endsection
@section('og_card', 'legal')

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
<h1 class="text-center my-5">{{$texts[0]->text}}</h1>
<div class="slider-outer">
	<div class="slider-inner not-active-slide" id="switzerland">
		<img src="{{asset('images/country-slider/switzerland.jpg')}}" class="w-100" >
	</div>
	<div  class="slider-inner active-slide"  id="germany">
		<img src="{{asset('images/country-slider/germany.jpg')}}" class="w-100">
	</div>
	<div class="slider-inner not-active-slide" id="austria">
		<img src="{{asset('images/country-slider/austria.jpg')}}" class="w-100" >	
	</div>
</div>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-8 offset-md-2 main-container">
			<div class="content" id="germany-content">
				<h2 class="text-center my-3">{{Session::get('locale')=='de' ? 'Deutschland'  : 'Germany'}}</h2>
				<p>{{$texts[1]->text}}</p>
			</div>
			<div class="content display-none" id="austria-content">
				<h2 class="text-center my-3">{{Session::get('locale')=='de' ? 'Österreich' : 'Austria'}}</h2>
				<p>{{$texts[1]->text}}</p>
			</div>
			<div class="content display-none" id="switzerland-content">
				<h2 class="text-center my-3">{{Session::get('locale')=='de' ? 'Schweiz' : 'Switzerland'}}</h2>
				<p>{{$texts[1]->text}}</p>
			</div>
		</div>
	</div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">

	$(document).on('click','.slider-inner', function(){
		$('.slider-inner').each(function(){
			$(this).removeClass('active-slide');
			$(this).addClass('not-active-slide');
		});
		$(this).addClass('active-slide');
		$(this).removeClass('not-active-slide');

		if($(this).attr('id')=='austria'){
			let austria = $(this);
			let germany = $('#germany');
			let switzerland = $('#switzerland');
			$(this).remove();
			$('#germany').remove();
			$('.slider-outer').append(germany);
			$('.slider-outer').append(austria);
			$('.slider-outer').append(switzerland);
			$('.content').addClass('display-none');
			$('#austria-content').removeClass('display-none');

		}
		else if($(this).attr('id')=='germany'){
			let germany = $(this);
			let austria = $('#austria');
			let switzerland = $('#switzerland');
			$(this).remove();
			$('#austria').remove();
			$('#switzerland').remove();;
			$('#germany').remove();
			$('.slider-outer').append(switzerland);
			$('.slider-outer').append(germany);
			$('.slider-outer').append(austria);
			$('.content').addClass('display-none');
			$('#germany-content').removeClass('display-none');

		}
		else if($(this).attr('id')=='switzerland'){
			let switzerland = $(this);
			let austria = $('#austria');
			let germany = $('#germany');
			$(this).remove();
			$('#austria').remove();
			$('#germany').remove();;
			$('#germany').remove();
			$('.slider-outer').append(austria);
			$('.slider-outer').append(switzerland);
			$('.slider-outer').append(germany);
			$('.content').addClass('display-none');
			$('#switzerland-content').removeClass('display-none');
		}
	});


</script>
@endsection