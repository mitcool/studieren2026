@extends('admin.dashboard')

@section('admin-content')
	<div class="p-3 container">
 		<h2 class="main-heading">Edit "{{$program->name_en}}" Program</h2>
 		<form action="{{route('edit-program',$program->id)}}" class="border p-3 confirm-first" enctype="multipart/form-data" method="POST">
 			{{csrf_field()}}
 			<div class="form-row">
		    <div class="form-group col-md-12 my-3">
		      <label class="fw-bold">Name (EN)</label>
		      <input type="text" name="name_en" class="form-control" required value="{{$program->name_en}}">
		    </div>
		    <div class="form-group col-md-12 my-3">
		      <label class="fw-bold">Name (DE)</label>
		      <input type="text" name="name_de" class="form-control" required value="{{$program->name_de}}">
		    </div>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Short description (EN)</label>
		    <textarea name="short_description_en" id="short_description_en" class="form-control" rows="5" required>{{$program->short_description_de}}</textarea>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Short description (DE)</label>
		    <textarea name="short_description_de" id="short_description_de" class="form-control" rows="5" required>{{$program->short_description_de}}</textarea>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Long description (EN)</label>
		    <textarea class="form-control" rows="5" name="long_description_en" required>{{$program->long_description_en}}</textarea> 
		  </div>
		  <div class="form-row my-3">
		      <label class="fw-bold">Long description (DE)</label>
		      <textarea class="form-control" rows="5" name="long_description_de" required>{{$program->long_description_de}}</textarea> 
			</div>
			<div class="form-row my-3">
				<select name="text_position" class="form-control" required>
					<option @if($program->text_position=='left') selected @endif value="left">Left</option>
					<option @if($program->text_position=='right') selected @endif value="right">Right</option>
				</select>
			</div>
			<hr>
			<div class="text-center">
				<p>Current image:</p>
				<img src="{{asset('images/programs')}}/{{$program->picture}}" class="w-25 mx-auto shadow">
				<p class="mt-2">(upload new image if you want to change the current image)</p>
			</div>
			<hr>
		    <div class="input-group mb-3">
			  <input type="file" class="form-control" id="picture" name="picture">
			  <label class="input-group-text" for="picture">Picture</label>
			</div>
		  <button type="submit" class="btn btn-dark">Update Program</button>
 		</form>
 		<hr>
 		<div class="d-flex justify-content-end w-100">
 			<form method="POST" action="{{route('delete-program',[$program->id])}}">
 				{{csrf_field()}}
 				<button class="btn btn-danger">Delete Program</button>
 			</form>
 		</div>
 	</div>
@endsection

@section('admin-scripts')
<script type="text/javascript">
	CKEDITOR.replace( 'long_description_en' );
  	CKEDITOR.replace( 'long_description_de' );
</script>
@endsection