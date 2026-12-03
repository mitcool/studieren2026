@extends('admin.dashboard')


@section('admin-css')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
<style type="text/css">
	.login-page{
		min-height: 80vh;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 40px 16px;
		background: #efefef;
	}
	.login-card{
		width: 100%;
		max-width: 448px;
		background: #fff;
		border-top: 4px solid #e3c98a;
		border-radius: 8px;
		box-shadow: 0 2px 12px rgba(0,0,0,0.08);
		padding: 32px;
	}
	.login-card h1{
		font-family: 'Montserrat', sans-serif;
		font-weight: 600;
		font-size: 24px;
		color: #0e3d63;
		text-align: center;
		margin-bottom: 6px;
	}
	.login-card .login-subtitle{
		text-align: center;
		color: #6b7280;
		font-size: 14px;
		margin-bottom: 28px;
	}
	.login-card .form-label{
		color: #1f2937;
		font-size: 16px;
		margin-bottom: 8px;
	}
	.login-card .form-control{
		border-color: #dcdfe3;
		border-radius: 6px;
		padding: 8px 12px;
	}
	.login-card .form-control:focus{
		border-color: #0e3d63;
		box-shadow: 0 0 0 .2rem rgba(14,61,99,.15);
	}
	.login-card .pin-input{
		text-align: center;
		font-size: 28px;
		letter-spacing: 10px;
		font-weight: 600;
	}
	.login-card .footer-link,
	.login-card .btn-link-plain{
		background: none;
		border: none;
		padding: 0;
		color: #1f2937;
		font-size: 14px;
		text-decoration: underline;
	}
	.login-card .btn-login{
		background: #0e3d63;
		color: #fff;
		border-radius: 6px;
		padding: 7px 12px;
		font-size: 16px;
	}
	.login-card .btn-login:hover{
		background: #0a2e4b;
		color: #fff;
	}
</style>
@endsection
@section('admin-content')
<div class="login-page">
	<div class="login-card">
		<h1>Enter verification code</h1>
		<p class="login-subtitle">
			We sent a 6-digit code to {{ $email ?? 'your email address' }}.<br>
			The code is valid for 10 minutes.
		</p>

		<form action="{{route('login-pin-post')}}" method="POST">
			{{csrf_field()}}
			<div class="mb-4">
				<label for="pin" class="form-label">Verification code</label>
				<input type="text" class="form-control pin-input" id="pin" name="pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" placeholder="000000" required autofocus>
			</div>

			<button type="submit" class="btn btn-login w-100">Verify and log in</button>
		</form>

		<div class="d-flex justify-content-between align-items-center mt-3">
			<form action="{{route('login-pin-resend')}}" method="POST" class="m-0">
				{{csrf_field()}}
				<button type="submit" class="btn-link-plain">Send a new code</button>
			</form>
			<a href="{{route('login')}}" class="footer-link">Back to login</a>
		</div>
	</div>
</div>
@endsection

@section('admin-scripts')
<script type="text/javascript">
	$('#pin').on('input', function(){
		this.value = this.value.replace(/\D/g, '').slice(0, 6);
	});
</script>
@endsection
