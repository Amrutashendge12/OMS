<!DOCTYPE html>
<html lang="en">
<head>
	<title>Eternal Office - LMS, Education and Course Theme</title>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="StackBros">
	<meta name="description" content="Eduport- LMS, Education and Course Theme">

	<!-- Dark mode script -->
	<script>
		const storedTheme = localStorage.getItem('theme');
		const getPreferredTheme = () => storedTheme || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light');
		const setTheme = function (theme) {
			document.documentElement.setAttribute('data-bs-theme', (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : theme);
		}
		setTheme(getPreferredTheme());
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap">

	<!-- Plugins CSS -->
	<link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">

	<!-- Theme CSS -->
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
<main>
	<section class="p-0 d-flex align-items-center position-relative overflow-hidden">
		<div class="container-fluid">
			<div class="row">
				<!-- Left Side -->
				<div class="col-12 col-lg-6 d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 vh-lg-100">
					<div class="p-3 p-lg-5 text-center">
						<h2 class="fw-bold">Welcome to our largest community</h2>
						<p class="mb-0 h6 fw-light">Let's learn something new today!</p>
						<img src="{{ asset('assets/images/element/02.svg') }}" class="mt-5" alt="">
						<div class="d-sm-flex mt-5 align-items-center justify-content-center">
							<ul class="avatar-group mb-2 mb-sm-0">
								@for ($i = 1; $i <= 4; $i++)
									<li class="avatar avatar-sm">
										<img class="avatar-img rounded-circle" src="{{ asset("assets/images/avatar/0$i.jpg") }}" alt="avatar">
									</li>
								@endfor
							</ul>
							<p class="mb-0 h6 fw-light ms-0 ms-sm-3">4k+ Students joined us, now it's your turn.</p>
						</div>
					</div>
				</div>

				<!-- Right Side / Form -->
				<div class="col-12 col-lg-6 m-auto">
					<div class="row my-5">
						<div class="col-sm-10 col-xl-8 m-auto">
							<span class="mb-0 fs-1">👋</span>
							<h1 class="fs-2">Login into Eternal Office!</h1>
							<p class="lead mb-4">Nice to see you! Please log in with your account.</p>

							<!-- Login Form -->
							<form method="POST" action="{{ route('login') }}">
								@csrf

								<!-- Email -->
								<div class="mb-4">
									<label for="email" class="form-label">Email address *</label>
									<div class="input-group input-group-lg">
										<span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
											<i class="bi bi-envelope-fill"></i>
										</span>
										<input type="email" id="email" name="email" class="form-control border-0 bg-light rounded-end ps-1 @error('email') is-invalid @enderror" placeholder="E-mail" value="{{ old('email') }}" required autofocus>
									</div>
									@error('email')
										<div class="text-danger small mt-1">{{ $message }}</div>
									@enderror
								</div>

								<!-- Password -->
								<div class="mb-4">
									<label for="password" class="form-label">Password *</label>
									<div class="input-group input-group-lg">
										<span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
											<i class="fas fa-lock"></i>
										</span>
										<input type="password" id="password" name="password" class="form-control border-0 bg-light rounded-end ps-1 @error('password') is-invalid @enderror" placeholder="Password" required>
									</div>
									@error('password')
										<div class="text-danger small mt-1">{{ $message }}</div>
									@enderror
								</div>

								<!-- Remember me & Forgot -->
								<div class="mb-4 d-flex justify-content-between">
									<div class="form-check">
										<input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
										<label class="form-check-label" for="remember">Remember me</label>
									</div>
									@if (Route::has('password.request'))
										<div class="text-primary-hover">
											<a href="{{ route('password.request') }}" class="text-secondary"><u>Forgot password?</u></a>
										</div>
									@endif
								</div>

								<!-- Submit -->
								<div class="d-grid">
									<button type="submit" class="btn btn-primary mb-0">Login</button>
								</div>
							</form>

							<!-- Divider -->
							<div class="position-relative my-4">
								<hr>
								<p class="small position-absolute top-50 start-50 translate-middle bg-body px-5">Or</p>
							</div>

							<!-- Register Link -->
							<div class="mt-4 text-center">
								<span>Don't have an account? <a href="{{ route('register') }}">Signup here</a></span>
							</div>

						</div>
					</div>
				</div>
			</div> <!-- row end -->
		</div>
	</section>
</main>
<!-- Include SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('registered'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Registration Successful!',
            text: 'You can now log in with your credentials.',
            confirmButtonText: 'OK'
        });
    </script>
@endif

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

<!-- Scripts -->
<script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/functions.js') }}"></script>
</body>
</html>
