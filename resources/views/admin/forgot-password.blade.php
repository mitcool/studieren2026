@extends('admin.dashboard')

@section('admin-content')
<div class="container-fluid" style="min-height:80vh;">
	<div class="modal d-block h-auto" tabindex="-1" data-backdrop="static" style="margin-top:300px;">
  		<div class="modal-dialog modal-dialog-centered">
    		<div class="modal-content bg-light shadow">
  				<div class="modal-body">
					<h5 class="fw-bold mb-3">Forgot password</h5>
					<p class="small text-muted">Enter your email address and we will send you a link to reset your password.</p>
					<form action="{{route('password.email')}}" method="POST">
				  		{{csrf_field()}}
					  <div class="mb-3">
					    <label for="email" class="form-label fw-bold">Email address</label>
					    <input type="email" class="form-control" id="email" name="email" value="{{old('email')}}" required>
					  </div>
				  		<div class="d-flex justify-content-between align-items-center">
					  		<button type="submit" class="btn btn-primary">Send reset link</button>
					  		<a href="{{route('login')}}" class="small">Back to login</a>
				  		</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
