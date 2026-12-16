<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="author" content="Kodinger">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Admin Login | Fab Aesthetics</title>
	@include('partials.favicons')
	<link rel="stylesheet" href="{{asset('login_assets/css/bootstrap.min.css')}}" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="{{asset('login_assets/css/my-login.css')}}">
	<style>
		.my-login-page .btn-primary{ background:#671b32; border-color:#671b32; }
		.my-login-page .btn-primary:hover, .my-login-page .btn-primary:focus{ background:#4c1425; border-color:#4c1425; }
		.my-login-page .form-control:focus{ border-color:#c48a99; box-shadow:0 0 0 .2rem rgba(103,27,50,.15); }
		.my-login-page .custom-control-input:checked~.custom-control-label::before{ background:#671b32; border-color:#671b32; }
	</style>
</head>

<body class="my-login-page">
	<section class="h-100">
		<div class="container h-100">
			<div class="row justify-content-md-center h-100">
				<div class="card-wrapper">
					<div class="brand">
						<img src="{{asset('assets/images/logo.png')}}" alt="logo">
					</div>
					<div class="card fat">
						<div class="card-body">
							<h4 class="card-title">Login</h4>
							@if(!empty($msg))
							<p class="alert alert-danger alert-block">{{$msg}}</p>
							@endif
							<form method="POST" class="my-login-validation" novalidate="" action="{{url('/admin/login')}}">
								<input type="hidden" name="_token" value="{{ csrf_token() }}">
								<div class="form-group">
									<label for="username">Username</label>
									<input id="username" type="text" class="form-control" name="username" value="" required autofocus autocomplete="username">
									<span style="color: red; float: left;"></span>
									<div class="invalid-feedback">
										Username is required
									</div>
								</div>

								<div class="form-group">
									<label for="password">Password
									</label>
									<input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
									<span style="color: red; float: left;"></span>
								    <div class="invalid-feedback">
								    	Password is required
							    	</div>
								</div>

								

								<div class="form-group m-0">
									<button type="submit" class="btn btn-primary btn-block">
										Login
									</button>
								</div>
							</form>
						</div>
					</div>
					<div class="footer">
						Copyright &copy; {{ date('Y') }} &mdash; Fab Aesthetics
					</div>
				</div>
			</div>
		</div>
	</section>

	<script src="{{asset('login_assets/js/jquery-3.3.1.slim.min.js')}}" crossorigin="anonymous"></script>
	<script src="{{asset('login_assets/js/popper.min.js')}}" crossorigin="anonymous"></script>
	<script src="{{asset('login_assets/js/bootstrap.min.js')}}" crossorigin="anonymous"></script>
</body>
</html>
