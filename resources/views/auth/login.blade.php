<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Berkah Jaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body.login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #003d29 0%, #075333 55%, #2d7548 100%);
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }
        .login-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 50%;
            background: #f5f8f5;
            padding: 6px;
            border: 2px solid #f5c842;
        }
    </style>
</head>
<body class="login-page">
    <div class="card login-card p-4 p-md-5 bg-white">
        <div class="text-center mb-4">
            <img
                src="{{ asset('images/logo_berkah-jaya.png') }}"
                alt="Logo Berkah Jaya"
                class="login-logo mb-3"
            >
            <h1 class="h4 fw-bold text-success mb-1">Toko Sembako Berkah Jaya</h1>
            <p class="text-muted small mb-0">Login Administrator</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2 small" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="berkahjaya@admin.test"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                Kembali ke Website Utama
            </a>
        </div>
    </div>
</body>
</html>
