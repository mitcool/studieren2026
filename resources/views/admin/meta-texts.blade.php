@extends('admin.dashboard')

@section('admin-css')
<style type="text/css">
	.custom-label{
		display: block;
		font-weight: bold;
		margin-bottom:5px;
	}
	h5{
		text-transform: uppercase;
		font-weight: bold;
		text-align: center;
		margin-bottom:20px;
		text-decoration: underline;
	}
	.form-group form{
		padding:20px;
		background: #f3f3f3;
	}
</style>
@endsection
@section('admin-content')
<div class="container p-3">
	<h2 class="main-heading">Meta information</h2>
	<div class="form-group">
		@foreach($pages as $page)
			<form action="{{route('save-meta-text')}}" method="POST">
				{{csrf_field()}}
				<h5>{{$page->page}}</h5>
				<label class="custom-label">Title EN (Up to 512 characters)</label>
				<textarea class="w-100" name="title">{{$page->title}}</textarea>
				<label class="custom-label">Title  DE (Up to 512 characters)</label>
				<textarea class="w-100" name="title_de">{{$page->title_de}}</textarea>
				<label class="custom-label">Meta keywords EN</label>
				<textarea class="w-100" name="keywords">{{$page->keywords}}</textarea>
				<label class="custom-label">Meta keywords DE </label>
				<textarea class="w-100" name="keywords_de">{{$page->keywords_de}}</textarea>
				<label class="custom-label">Meta description EN</label>
				<textarea class="w-100" rows="10" name="description">{{$page->description}}</textarea>
				<label class="custom-label">Meta description DE </label>
				<textarea class="w-100" rows="10" name="description_de">{{$page->description_de}}</textarea>
				<br>
				<input type="hidden" name="page" value="{{$page->page}}">
				<button class="btn-green submit-btn">Save Changes</button>
			</form>
		<hr>
		@endforeach
	</div>
</div>
@endsection