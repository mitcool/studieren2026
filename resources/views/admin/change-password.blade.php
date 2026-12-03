@extends('admin.dashboard')

@section('admin-css')

<style type="text/css">
	.jumbotron { 
	  padding: 30px; /* fills out the jumbotron */
	  background-color: #f2f2f2;
	  margin-top:30px;
	  border-radius:10px;
	   box-shadow: 0 3px 10px rgb(0 0 0 / 0.2);
	}
</style>
@endsection
@section('admin-content')

<div class="container-fluid" style="min-height:80vh">
	<div class="row">
		<div class="col-md-5 mx-auto jumbotron">
			<form action="{{route('change-password-post')}}" method="POST">
			  {{csrf_field()}}
			  <div class="mb-3">
			    <label for="old_password" class="form-label fw-bold">Old password</label>
			    <input type="password" class="form-control" id="old_password" aria-describedby="emailHelp" name="old_password" required>
			  </div>
			  <div class="mb-3">
			    <label for="new_password" class="form-label fw-bold">New Password</label>
			    <input type="password" class="form-control" id="new_password" name="new_password" required>
			  </div>
			  <div class="mb-3">
			    <label for="confirm_password" class="form-label fw-bold">Confirm new password</label>
			    <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
			  </div>
			  <button type="submit" class="btn btn-primary">Change Password</button>
			</form>	
		</div>
	</div>
</div>
@endsection