<nav class="navbar navbar-expand-lg navbar-dark navbar-berkah">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img
                class="logo-navbar me-2"
                src="{{ asset('images/logo_berkah-jaya.png') }}"
                alt="Logo Berkah Jaya"
                width="55"
                height="55"
            >

            <span class="fw-bold">Berkah Jaya</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('produk', 'produk.detail') ? 'active' : '' }}"
                        href="{{ route('produk') }}"
                    >
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}"
                        href="{{ route('berita.index') }}"
                    >
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
                        href="{{ route('galeri') }}"
                    >
                        Galeri
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                        href="{{ route('tentang') }}"
                    >
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                        href="{{ route('kontak') }}"
                    >
                        Kontak
                    </a>
                </li>

                @php($cartCount = \App\Support\Cart::totalQty())
                <li class="nav-item ms-lg-2">
                    <a
                        class="btn btn-outline-light btn-sm fw-semibold px-3 {{ request()->routeIs('keranjang.*', 'checkout.*') ? 'active text-dark bg-white' : '' }}"
                        href="{{ route('keranjang.index') }}"
                    >
                        Keranjang
                        @if ($cartCount > 0)
                            <span class="badge text-bg-warning ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a
                        class="btn btn-warning btn-sm fw-semibold px-3"
                        href="{{ session()->has('admin_id') ? route('admin.dashboard') : route('login') }}"
                    >
                        {{ session()->has('admin_id') ? 'Dashboard Admin' : 'Admin' }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
