<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ config('company.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #16181d; min-height: 100vh; }
        .login-card { max-width: 420px; border: 0; border-radius: 1rem; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

<div class="card login-card shadow-lg w-100">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="display-6 mb-1"><i class="bi bi-bag-heart-fill"></i></div>
            <h1 class="h4 mb-1">{{ config('company.name') }}</h1>
            <p class="text-secondary mb-0">Masuk ke halaman admin</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning py-2 small">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="admin@raffathrift.com"
                       autocomplete="username" autofocus required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                       autocomplete="current-password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-dark w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-secondary text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke website</a>
        </div>
    </div>
</div>

</body>
</html>
