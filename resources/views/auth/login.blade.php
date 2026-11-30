<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="halaman-login">
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-1">Perpustakaan Mini</h1>
                    <p class="text-muted small mb-4">Masuk untuk mengelola data perpustakaan.</p>

                    @if (session('sukses'))
                        <div class="alert alert-success py-2 small">{{ session('sukses') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required autofocus autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-dark w-100" type="submit">Masuk</button>
                    </form>

                    <hr class="my-4">
                    <p class="small text-muted mb-1">Akun contoh dari seeder:</p>
                    <p class="small text-muted mb-0">admin@perpustakaan.test / admin123</p>
                    <p class="small text-muted">petugas@perpustakaan.test / petugas123</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>