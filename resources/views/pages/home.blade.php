@extends('layouts.app')

@section('title', 'Home')

@section('styles')
    <style>
        .hero-home {
            --hero-background: url("{{ asset('images/bg-home.png') }}");
        }
    </style>
@endsection

@section('content')
    {{-- HERO SECTION --}}
    <section class="hero-home">
        <div class="container hero-home-container">
            {{-- TEKS UTAMA --}}
            <div class="hero-home-content">
                <p class="hero-welcome">
                    Selamat Datang di
                </p>

                <h1>
                    Toko Sembako
                    <span>Berkah Jaya</span>
                </h1>

                <p class="hero-description">
                    Menyediakan berbagai kebutuhan sehari-hari
                    dengan harga terjangkau dan kualitas terbaik.
                </p>

                <a class="btn-hero" href="{{ route('produk') }}">
                    Lihat Produk
                </a>
                <a class="btn-hero" href="{{ route('tentang') }}">
                    Tentang Kami
                </a>
            </div>

            {{-- LOGO BESAR DI SISI KANAN --}}
            <div class="hero-home-logo">
                <img
                    src="{{ asset('images/logo_berkah-jaya.png') }}"
                    alt="Logo Toko Sembako Berkah Jaya"
                >
            </div>
        </div>
    </section>

    {{-- PRODUK UNGGULAN --}}
    <section class="produk-unggulan">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4" role="alert">
                    <span>{{ session('success') }}</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('keranjang.index') }}" class="btn btn-outline-success btn-sm">Lihat Keranjang</a>
                        <a href="{{ route('checkout.index') }}" class="btn btn-success btn-sm">Checkout</a>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mb-4" role="alert">{{ session('error') }}</div>
            @endif

            <div class="section-heading">
                <span class="section-eyebrow">
                    PILIHAN KAMI
                </span>

                <h2>Produk Unggulan</h2>

                <p>
                    Kebutuhan pokok untuk menemani keseharian
                    keluarga Anda.
                </p>
            </div>

            <div class="row g-4 mb-4">
                @foreach ($products as $product)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm">
                            <img
                                class="card-img-top"
                                src="{{ asset('images/produk/' . $product->gambar) }}"
                                alt="{{ $product->nama_produk }}"
                                style="height: 180px; object-fit: contain; padding: 12px;"
                            >

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    {{ $product->nama_produk }}
                                </h5>

                                <p class="text-muted small mb-2">
                                    {{ $product->kategori }}
                                </p>

                                <p class="fw-bold text-success">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    / {{ $product->satuan }}
                                </p>

                                <div class="mt-auto d-grid gap-2">
                                    @if ($product->stok > 0)
                                        <form action="{{ route('keranjang.add', $product) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                                + Keranjang
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                            Stok Habis
                                        </button>
                                    @endif

                                    <a
                                        class="btn btn-outline-success btn-sm"
                                        href="{{ route('produk.detail', $product->id) }}"
                                    >
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center">
                <a class="btn btn-berkah" href="{{ route('produk') }}">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    {{-- MENGAPA MEMILIH KAMI --}}
    <section class="home-benefits">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-eyebrow">KEUNGGULAN KAMI</span>
                <h2>Mengapa Memilih Berkah Jaya?</h2>
                <p>
                    Kami berupaya menyediakan kebutuhan sehari-hari
                    dengan pelayanan yang baik untuk pelanggan.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="home-benefit-card">
                        <div class="home-benefit-icon">💰</div>
                        <h5>Harga Terjangkau</h5>
                        <p>
                            Pilihan kebutuhan sehari-hari dengan
                            harga yang bersahabat.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="home-benefit-card">
                        <div class="home-benefit-icon">🛒</div>
                        <h5>Produk Beragam</h5>
                        <p>
                            Berbagai kebutuhan pokok dan rumah
                            tangga tersedia untuk pelanggan.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="home-benefit-card">
                        <div class="home-benefit-icon">🤝</div>
                        <h5>Pelayanan Ramah</h5>
                        <p>
                            Kami berusaha memberikan pelayanan
                            yang ramah dan membantu.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="home-benefit-card">
                        <div class="home-benefit-icon">🏪</div>
                        <h5>Mudah Dijangkau</h5>
                        <p>
                            Toko sembako untuk membantu memenuhi
                            kebutuhan harian Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TENTANG TOKO --}}
    <section class="home-about">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="section-eyebrow">TENTANG USAHA KAMI</span>

                    <h2 class="home-about-title">Kebutuhan Harian Anda,Pilihan di Berkah Jaya</h2>
                    <p class="home-about-text">
                        Toko Sembako Berkah Jaya menyediakan berbagai kebutuhan pokok dan kebutuhan rumah 
                        tangga untuk membantu memenuhikeperluan sehari-hari.
                    </p>

                    <p class="home-about-text">
                        Kami terus berupaya memberikan pilihan
                        produk yang sesuai dengan kebutuhan
                        pelanggan serta pelayanan yang baik.
                    </p>

                    <a class="btn btn-berkah" href="{{ route('tentang') }}">
                        Kenali Toko Kami
                    </a>
                </div>

                <div class="col-lg-5">
                    <div class="home-about-panel">
                        <div class="home-about-symbol">🏪</div>
                        <h3>Berkah Jaya</h3>
                        <p>
                            Toko Sembako & Kebutuhan Harian
                        </p>
                        <div class="home-about-line"></div>
                        <span>
                            Melengkapi kebutuhan sehari-hari
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BERITA TERBARU --}}
    @if ($articles->isNotEmpty())
        <section class="py-5 bg-white">
            <div class="container">
                <div class="section-heading">
                    <span class="section-eyebrow">KABAR TOKO</span>
                    <h2>Berita &amp; Info Terbaru</h2>
                    <p>Informasi dan tips seputar kebutuhan harian dari {{ $profil->nama_usaha }}.</p>
                </div>

                <div class="row g-4 mb-4">
                    @foreach ($articles as $article)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                @if ($article->gambar_url)
                                    <img
                                        src="{{ $article->gambar_url }}"
                                        alt="{{ $article->judul }}"
                                        class="card-img-top"
                                        style="height: 180px; object-fit: cover;"
                                    >
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted mb-2">
                                        {{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at?->translatedFormat('d F Y') }}
                                    </small>
                                    <h5 class="card-title fw-bold">{{ $article->judul }}</h5>
                                    <p class="text-muted small mb-3">
                                        {{ $article->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($article->isi), 100) }}
                                    </p>
                                    <a href="{{ route('berita.show', $article->slug) }}" class="btn btn-outline-success btn-sm mt-auto align-self-start">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center">
                    <a class="btn btn-outline-berkah" href="{{ route('berita.index') }}">
                        Lihat Semua Berita
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- AJAKAN MENGHUBUNGI TOKO --}}
    <section class="home-contact-cta">
        <div class="container text-center">
            <span class="section-eyebrow">
                KAMI SIAP MEMBANTU
            </span>

            <h2>Ada yang Ingin Anda Tanyakan?</h2>

            <p>
                Kunjungi halaman kontak untuk melihat informasi
                alamat dan cara menghubungi Toko Berkah Jaya.
            </p>

            <a class="btn btn-berkah" href="{{ route('kontak') }}">
                Hubungi Kami
            </a>
        </div>
    </section>
@endsection
