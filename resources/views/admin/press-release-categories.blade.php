@extends('admin.dashboard')

@section('admin-content')

<div class="container-fluid text-center">
	<div class="row">
		<h2 class="my-3 main-heading">Create Press Release Category</h1>
		<div class="col-md-6 offset-md-3">
			<form class="edit-form p-3 bg-light shadow confirm-first" method="post" action="{{route('press-release-category-create')}}">
				{{csrf_field()}}
				<input type="text" name="name_en" placeholder="Name (EN)" class="form-control my-2" required>
				<input type="text" name="name_de" placeholder="Name (DE)" class="form-control my-2" required>
				<button class="btn-green my-2 btn shadow">Create</button>
			</form>
		</div>
	</div>	
	<div class="row p-3">
		<h2 class="my-3 main-heading">Existing Press Release Categories</h2>
		@foreach($press_release_categories as $category)
				<div class="col-md-6 my-3">
					<form class="edit-form p-3 bg-light shadow confirm-first" method="post" action="{{route('press-release-category-edit',$category->id)}}">
						{{csrf_field()}}
						<input type="text" name="name_en" class="form-control my-2" required value="{{$category->name_en}}">
						<input type="text" name="name_de" class="form-control my-2" required value="{{$category->name_de}}">
						<button class="btn-yellow my-2 btn shadow">Update</button>
					</form>
					<div class="w-100 bg-light p-3" style="text-align: right;">
						<form class="delete-form w-100 confirm-first" method="post" action="{{route('press-release-category-delete',$category->id)}}">
							{{csrf_field()}}
							<hr>
							<button class="btn-red my-2 btn shadow">Delete</button>
						</form>
					</div>					
				</div>	
		@endforeach
	</div>
	
</div>

@endsection