@extends('admin.dashboard')

@section('admin-content')

<div class="container-fluid p-3">
	<h2 class="main-heading">Legal Texts</h2>
	<form action="{{route('change-text')}}" method="POST" class="confirm-first">
	{{csrf_field()}}
	  @foreach($texts as $text)
	  <div class="form-group row my-2">
	    <label for="staticEmail" class="col-sm-2 col-form-label">{{$text->name_en}}</label>
	    <div class="col-sm-10">
	      <textarea name="texts_en[]" class="form-control @if($text->type == 'long') ckeditor @endif" rows="5">{{$text->text_en}}</textarea>
	    </div>
	  </div>
	  <div class="form-group row my-2">
	    <label for="staticEmail" class="col-sm-2 col-form-label">{{$text->name_de}}</label>
	    <div class="col-sm-10">
	      <textarea name="texts_de[]" class="form-control @if($text->type == 'long') ckeditor @endif" rows="5">{{$text->text_de}}</textarea>
	    </div>
	  </div>
	  <input type="hidden" name="ids[]" value="{{$text->id}}">
	  @endforeach
	  <hr>
	  <button class="submit-btn">Save Changes</button>
	</form>
</div>
@endsection