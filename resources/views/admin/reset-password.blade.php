@extends('admin.dashboard')

@section('admin-content')
<div class="container-fluid" style="min-height:80vh;">
	<div class="modal d-block h-auto" tabindex="-1" data-backdrop="static" style="margin-top:300px;">
  		<div class="modal-dialog modal-dialog-centered">
    		<div class="modal-content bg-light shadow">
  				<div class="modal-body">
					<h5 class="fw-bold mb-3">Reset password</h5>
					<form action="{{route('password.update')}}" method="POST">
				  		{{csrf_field()}}
				  		<input type="hidden" name="token" value="{{$token}}">
					  <div class="mb-3">
					    <label for="email" class="form-label fw-bold">Email address</label>
					    <input type="email" class="form-control" id="email" name="email" value="{{old('email',$email)}}" required>
					  </div>
					  <div class="mb-3">
					    <label for="password" class="form-label fw-bold">New password</label>
					    <input type="password" class="form-control" id="password" name="password" required minlength="8">
					  </div>
					  <div class="mb-3">
					    <label for="password_confirmation" class="form-label fw-bold">Confirm new password</label>
					    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8">
					  </div>
				  		<button type="submit" class="btn btn-primary">Reset password</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
