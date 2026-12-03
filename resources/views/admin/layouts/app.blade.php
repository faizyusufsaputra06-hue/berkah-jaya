<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Admin Berkah Jaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body.admin-body {
            background-color: #f4f7f5;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #003d29;
            color: #ffffff;
            flex-shrink: 0;
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.82);
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .admin-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }
        .admin-sidebar .nav-link.active {
            background-color: #f5c842;
            color: #003d29;
            font-weight: 700;
        }
        .admin-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e3eae5;
        }
        .admin-brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 50%;
            background: #ffffff;
            padding: 3px;
        }
    </style>
    @stack('styles')
</head>
<body class="admin-body">
    <div class="d-flex">
        {{-- Sidebar Desktop --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none pb-3 mb-3 border-bottom border-white border-opacity-25">
                <img src="{{ asset('images/logo_berkah-jaya.png') }}" alt="Logo" class="admin-brand-logo">
                <div>
                    <div class="fw-bold lh-sm">Berkah Jaya</div>
                    <small class="text-warning">Panel Admin</small>
                </div>
            </a>

            @include('admin.layouts.nav')

            <div class="mt-auto pt-3 border-top border-white border-opacity-25">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="nav-link small mb-2">
                    Lihat Website Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Offcanvas Sidebar Mobile --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="adminMobileNav" style="background-color: #003d29 !important;">
            <div class="offcanvas-header border-bottom border-white border-opacity-25">
                <h5 class="offcanvas-title fw-bold">Admin Berkah Jaya</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                @include('admin.layouts.nav')
                <div class="mt-auto pt-3 border-top border-white border-opacity-25">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="nav-link text-white small mb-2">
                        Lihat Website Publik
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="admin-topbar px-3 px-md-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <button
                        class="btn btn-outline-success btn-sm d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminMobileNav"
                        aria-controls="adminMobileNav"
                    >
                        Menu
                    </button>
                    <h1 class="h5 fw-bold mb-0 text-dark">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('admin.akun.edit') }}" class="text-end d-none d-sm-block text-decoration-none" title="Pengaturan Akun Admin">
                        <div class="fw-semibold small text-dark">{{ $admin->name ?? 'Administrator' }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Kelola Akun</div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-lg-none">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="fw-semibold mb-1">Periksa kembali input Anda:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
