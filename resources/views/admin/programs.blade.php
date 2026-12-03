@extends('admin.dashboard')

@section('admin-content')
	<div class="p-3 container">
 		<h2 class="main-heading">Add New Program</h2>
 		<form action="{{route('add-program')}}" class="border p-3 confirm-first" enctype="multipart/form-data" method="POST">
 			{{csrf_field()}}
 			<div class="form-row">
		    <div class="form-group col-md-12 my-3">
		      <label class="fw-bold">Name (EN)</label>
		      <input type="text" name="name_en" class="form-control" required>
		    </div>
		    <div class="form-group col-md-12 my-3">
		      <label class="fw-bold">Name (DE)</label>
		      <input type="text" name="name_de" class="form-control" required>
		    </div>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Short description (EN)</label>
		    <textarea name="short_description_en" class="form-control" rows="5" required></textarea>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Short description (DE)</label>
		    <textarea name="short_description_de" class="form-control" rows="5" required></textarea>
		  </div>
		  <div class="form-group my-3">
		    <label class="fw-bold">Long description (EN)</label>
		    <textarea class="form-control" rows="5" name="long_description_en" id="long_description_en" required></textarea> 
		  </div>
		  <div class="form-row my-3">
		      <label class="fw-bold">Long description (DE)</label>
		      <textarea class="form-control" rows="5" name="long_description_de" id="long_description_de" required></textarea> 
			</div>
		  <div class="form-row my-3">
		  	   <label class="fw-bold">Text Position</label>
				<select class="form-control" name="text_position">
					<option value="left">Left</option>
					<option value="right">Right</option>
				</select>
			</div>
		    <div class="input-group mb-3">
			  <input type="file" class="form-control" id="picture" required name="picture">
			  <label class="input-group-text" for="picture">Picture</label>
			</div>
		  <button type="submit" class="btn btn-dark">Create Program</button>
 		</form>
 		<hr>
 		<h2 class="main-heading">Choose program to edit</h2>

 		<div class="row">
 			@foreach($programs as $program)
 			<div class="col-md-4">
	 			<a href="{{route('admin-edit-program',[$program->id])}}" style="text-decoration: none;margin:10px 0;">
	 				<div class="border shadow p-3">
	 					<img src="{{asset('images/programs')}}/{{$program->picture}}" class="w-100">
		 				<p class="my-2 text-center">{{$program->name_en}}</p>
	 				</div>
		 		</a>
 			</div>
	 		@endforeach
 		</div>
 		
 		<hr>
 		<h2 class="main-heading">Add testimonial</h2>
 		<form class="border p-3 confirm-first" method="POST" action="{{route('create-testimonial')}}" enctype="multipart/form-data">
 			{{csrf_field()}}
 			<div class="form-group my-3">
 				<label class="fw-bold">Testimonial Name</label>
 				<input type="text" name="name" class="form-control" required>
 			</div>
 			<div class="form-group my-3">
 				<label class="fw-bold">Testimonial Job</label>
 				<input type="text" name="position" class="form-control" required>
 			</div>
 			<div class="form-group my-3">
 				<label class="fw-bold">Testimonial Text</label>
 				<textarea name="content" class="form-control" rows="5" required></textarea>
 			</div>
 			 <div class="input-group mb-3">
			  <input type="file" class="form-control" id="picture" required name="picture">
			  <label class="input-group-text" for="picture">Picture</label>
			</div>
 			 <button type="submit" class="btn btn-dark">Add Testimonial</button>
 		</form>

 		<hr>
 		@foreach($testimonials as $testimonial)
 		<div class="row shadow my-2 p-2">
 			<div class="col-md-3">
 				<img src="{{asset('images/testimonials')}}/{{$testimonial->picture}}" class="w-50">
 			</div>		
 			<div class="col-md-6"></div>
 			<div class="col-md-3 d-flex align-items-center justify-content-end">
 				<form action="{{route('delete-testimonial',$testimonial->id)}}" method="POST" class="confirm-first">
 					{{csrf_field()}}
 					<button class="btn btn-red">Delete testimonial</button>
 				</form>
 			</div>
 		</div>
 			
 		@endforeach
 	</div>
@endsection

@section('admin-scripts')
<script type="text/javascript">
	  CKEDITOR.replace( 'long_description_en' );
	  CKEDITOR.replace( 'long_description_de' );
</script>
@endsection