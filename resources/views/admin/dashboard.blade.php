@extends('layouts.main')

@section('css')
<style type="text/css">
	.submit-btn{
		background: #01509B;
		color:white;
		padding:5px 16px;
		border:none;
	}
	.error,
	.success{
		padding:15px;
		width:50%;
		margin:0 auto;
		text-align: center;
		font-size:18px;
		background: white;
		position:relative;
		font-weight: bold;
	}
	.success{
		border-top:5px solid #52C41A;
		color:#52C41A;
	}
	.error{
		border-top:5px solid #cc0000;
		color:#cc0000;
	}
	.close-error,
	.close-success{
		position:absolute;
		right: 10px;
		top:10px;
		border-radius:100%;
		font-size: 26px;
		width:20px;
		color:grey;
		cursor:pointer;
		z-index: 1000;
	}
	.shadow{
		box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);
	}
	.main-heading{
		padding:20px;
		font-weight: bold;
		text-align:center;
	}
	.sidebar .nav-link{
		font-weight: bold;
		color:black;
		font-size: 16px !important;
		text-transform: uppercase;
		padding:20px;
	}
	.sidebar .nav-link:hover{
		background:#f3f3f3;
	}
	.active-link{
		background: #E7CEA5 !important;
	}
	.wrong,
	.check{
		width:27px;
		height:27px;
		font-weight:bold;
		border:none;
		border-radius:100%;
		color:white;
	}
	.check{
		background:#52C41A;

	}
	.wrong{
	    background:#CC0000;

	}
	.btn-yellow{
		background: #E8CE00;
		color:white;
	}
	.btn-green{
		background: #52C41A;
		color:white;
	}
	.btn-red{
		background: #C40B00;
		color:white;
	}
	.btn-yellow:hover,
	.btn-green:hover,
	.btn-red:hover{
		color:white;
	}
</style>

@yield('admin-css')

<script src={{asset('ckeditor/ckeditor.js')}}></script>
@endsection
@section('content')

<div class="container-fluid p-0 m-0">
	<div class="row">
		@auth
		<div class="col-md-2">
			<ul class="nav flex-column bg-light sidebar" style="min-height:80vh;height: 100%;">
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-programs') active-link @endif" aria-current="page" href="{{route('admin-programs')}}">Programs</a>
			  </li>
			   <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-calculator') active-link @endif" href="{{route('admin-calculator')}}">Calculator</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-professorship') active-link @endif" href="{{route('admin-professorship')}}">Professorship</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-legal') active-link @endif" href="{{route('admin-legal')}}">Legal Situation</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(in_array(request()->route()->getName(), ['admin-news','admin-news-create','edit-single-news'])) active-link @endif" href="{{route('admin-news')}}">News Explorer</a>
			  </li>
			   <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-news-categories') active-link @endif" href="{{route('admin-news-categories')}}">News Categories</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(in_array(request()->route()->getName(), ['admin-facts','admin-facts-create','edit-single-fact'])) active-link @endif" href="{{route('admin-facts')}}">Facts Hub</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-fact-categories') active-link @endif" href="{{route('admin-fact-categories')}}">Fact Categories</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(in_array(request()->route()->getName(), ['admin-press-releases','admin-press-releases-create','edit-single-press-release'])) active-link @endif" href="{{route('admin-press-releases')}}">Press Releases</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-press-release-categories') active-link @endif" href="{{route('admin-press-release-categories')}}">Press Release Categories</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-faq') active-link @endif" href="{{route('admin-faq')}}" >FAQ</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-legal-texts') active-link @endif" href="{{route('admin-legal-texts')}}">Legal texts</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-meta-texts') active-link @endif" href="{{route('admin-meta-texts')}}">Meta Information</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-llms-txt') active-link @endif" href="{{route('admin-llms-txt')}}">llms.txt</a>
			  </li>
			  <li class="nav-item">
			    <a class="nav-link @if(request()->route()->getName()=='admin-password') active-link @endif" href="{{route('admin-password')}}">Change Password</a>
			  </li>
			</ul>
		</div>
		@endauth
		<div class="@auth col-md-10 @else col-12 @endauth">
			@if(session('success_message'))
				<div class="success shadow"><button class="check">&#10003;</button> {{session('success_message')}}<span class="close-success">&times;</span></div>
			@endif

			@if(session('error_message'))
				<div class="error shadow"><button class="wrong">&#10539;</button> {{session('error_message')}}<span class="close-error">&times;</span></div>
			@endif
			
			@if ($errors->any())
		        @foreach ($errors->all() as $error)
		            <div class="error shadow"><button class="check">&#10003;</button> {{ $error }}<span class="close-error">&times;</span></div>
		         @endforeach
			@endif
			@yield('admin-content')
		</div>
	</div>
</div>
@yield('admin-scripts')

<script>
	$('.close-success').on('click',function(){
		$('.success').remove();
	});
	$('.close-error').on('click',function(){
		$('.error').remove();
	});

	$('.confirm-first').on('submit',function(){
		return confirm('Are you sure ?');
	})
</script>
@endsection