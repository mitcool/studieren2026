@extends('admin.dashboard')

@section('admin-content')
<div class="container p-3">
	<h2 class="main-heading">Add Faq</h2>
	<form action="{{route('add-faq')}}" class="border p-3 confirm-first" enctype="multipart/form-data" method="POST">
	{{csrf_field()}}
	<div class="form-row">
	    <div class="form-group col-md-12 my-3">
	      <label class="fw-bold">Question</label>
	      <input type="text" name="question" class="form-control" required>
	    </div>
	  </div>
	  <div class="form-group my-3">
	    <label class="fw-bold">Answer</label>
	    <textarea name="answer" id="answer" class="form-control" rows="5" required></textarea>
	  </div>
	  <button type="submit" class="btn btn-dark">Add Faq</button>
 	</form>

	<h2 class="main-heading mt-5">Existing FAQs</h2>
	@forelse($faqs as $faq)
		<div class="border bg-light shadow p-3 my-3">
			<form action="{{route('edit-faq',$faq->id)}}" method="POST" class="confirm-first">
				{{csrf_field()}}
				<div class="form-group mb-3">
					<label class="fw-bold">Question</label>
					<input type="text" name="question" class="form-control" value="{{$faq->question}}" required>
				</div>
				<div class="form-group mb-2">
					<label class="fw-bold">Answer</label>
					<textarea name="answer" class="form-control" rows="4" required>{{$faq->answer}}</textarea>
				</div>
				<button type="submit" class="btn btn-yellow shadow mt-2">Update</button>
			</form>
			<div class="text-end">
				<form action="{{route('delete-faq')}}" method="POST" class="confirm-first d-inline">
					{{csrf_field()}}
					@method('DELETE')
					<input type="hidden" name="faq_id" value="{{$faq->id}}">
					<button type="submit" class="btn btn-red shadow mt-2">Delete</button>
				</form>
			</div>
		</div>
	@empty
		<p class="text-muted">No FAQs yet.</p>
	@endforelse
</div>
	
@endsection

@section('admin-scripts')
	<script type="text/javascript"></script>
@endsection