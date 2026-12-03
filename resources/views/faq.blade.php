@extends('layouts.main')

@use('App\Support\Schema')
@push('schema')
{{ Schema::render(
	Schema::faqPage($faqs, Schema::locale() == 'de' ? $meta->title_de : $meta->title, Schema::locale() == 'de' ? $meta->description_de : $meta->description),
	Schema::breadcrumbs(['FAQ' => null]),
) }}
@endpush

@section('title'){{Session::get('locale')=='de' ? $meta->title_de : $meta->title}}

@endsection

@section('description'){{ (Session::get('locale')=='de' ? $meta?->description_de : $meta?->description) ?: (Session::get('locale')=='de' ? 'Fragen und Antworten rund um die Promotion: Zulassung, Voraussetzungen, Dauer, Kosten und die Anerkennung von Doktortiteln.' : 'Questions and answers about doing a doctorate: admission, requirements, duration, costs and the recognition of doctoral degrees.') }}@endsection
@section('og_card', 'faq')

@section('css')
<style type="text/css">
	.main-container{
		min-height:90vh;padding: 30px;
	}
	.jumbotron{
		margin-top: 50px;
	}
	.question-wrapper{
		border:1px solid lightgray;
		margin:5px 0;
	}
	.question{
		background: #DFDFDF;padding:20px;cursor: pointer;color:#01509B;
	}
	.answer{
		border:1px solid lightgray;
	}
	.plus{
		font-size: 20px;
		font-weight: bold;
	}
	.answer div{
		padding:20px;
	}
</style>

@endsection

@section('content')

<div class="container main-container">
	<h1 class="text-center fw-bold">FAQ</h1>
	<div class="jumbotron shadow">
		@foreach($faqs as $faq)
		  <div class="question-wrapper">
			  	<div data-bs-toggle="collapse" data-bs-target="#collapseExample{{$faq->id}}" aria-expanded="false" aria-controls="collapseExample{{$faq->id}}" class="row m-0 question">
			   		<div class="col-md-10 p-0"><h4 class="m-0">{{$faq->question}}</h4></div>
			   		<div class="col-md-2 text-end"><span class="plus">+</span></div>
			  	</div>
				<div class="collapse answer" id="collapseExample{{$faq->id}}">
				  <div>
				   	{{$faq->answer}}
				  </div>
				</div>
			</div>
		@endforeach
	</div>
</div>
@endsection

@section('scripts')
	<script type="text/javascript">
		$('.question').on('click',function(){
			let plus = $(this).closest('.question-wrapper').find('.plus');
			if(plus.html()=='+'){
				plus.html('-');
			}
			else{
				plus.html('+');
			}
		});
	</script>
@endsection