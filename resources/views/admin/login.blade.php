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
	.login-card .forgot-link,
	.login-card .footer-link{
		color: #1f2937;
		font-size: 14px;
		text-decoration: underline;
	}
	.login-card .password-toggle{
		border: 1px solid #6b7280;
		border-radius: 0 6px 6px 0;
		background: #fff;
		color: #6b7280;
		width: 42px;
	}
	.login-card .password-toggle:hover{
		background: #f5f5f5;
	}
	.login-card .password-group .form-control{
		border-radius: 6px 0 0 6px;
	}
	.login-card .form-check-input{
		border-color: #c4c8cd;
	}
	.login-card .form-check-input:checked{
		background-color: #0e3d63;
		border-color: #0e3d63;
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
		<h1>Log in to your account</h1>
		<p class="login-subtitle">Enter your email and password below to log in</p>

		<form action="{{route('login-post')}}" method="POST">
			{{csrf_field()}}
			<div class="mb-3">
				<label for="email" class="form-label">Email address</label>
				<input type="email" class="form-control" id="email" name="email" value="{{old('email')}}" placeholder="email@example.com" autocomplete="email" required autofocus>
			</div>

			<div class="mb-3">
				<div class="d-flex justify-content-between align-items-center">
					<label for="password" class="form-label">Password</label>
					<a href="{{route('password.request')}}" class="forgot-link mb-2">Forgot your password?</a>
				</div>
				<div class="input-group password-group">
					<input type="password" class="form-control" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
					<button type="button" class="btn password-toggle" id="password-toggle" aria-label="Show password">
						<i class="far fa-eye"></i>
					</button>
				</div>
			</div>

			<div class="form-check mb-4">
				<input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @if(old('remember')) checked @endif>
				<label class="form-check-label" for="remember">Remember me</label>
			</div>

			@unless(app()->environment('local'))
			<div class="d-flex justify-content-center mb-4">
				<div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.key')}}"></div>
			</div>
			@endunless

			<button type="submit" class="btn btn-login w-100">Log in</button>
		</form>
	</div>
</div>

@endsection

@section('admin-scripts')
<script type="text/javascript">
	$('#password-toggle').on('click', function(){
		const input = $('#password');
		const show = input.attr('type') === 'password';
		input.attr('type', show ? 'text' : 'password');
		$(this).attr('aria-label', show ? 'Hide password' : 'Show password');
		$(this).find('i').toggleClass('fa-eye fa-eye-slash');
	});
</script>
@endsection
