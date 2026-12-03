@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('styles')
    <style>
        .about-hero {
            --about-background: url("{{ asset('images/bg-tentang.png') }}");
        }
    </style>
@endsection

@section('content')
    {{-- HERO TENTANG KAMI --}}
    <section class="about-hero">
        <div class="about-hero-overlay"></div>

        <div class="container about-hero-container">
            <div class="about-hero-content">
                <span class="about-eyebrow">
                    MENGENAL BERKAH JAYA
                </span>

                <h1>
                    Lebih Dekat dengan
                    <span>{{ $profil->nama_usaha }}</span>
                </h1>

                <p>
                    {{ $profil->tagline ?: 'Sahabat kebutuhan harian keluarga Anda, dengan harga terjangkau dan pelayanan ramah.' }}
                </p>

                <div class="about-hero-info">
                    <span class="about-open-dot"></span>
                    Buka setiap hari, pukul {{ $profil->jam_buka }}
                </div>

                <a class="btn-about-hero" href="{{ route('produk') }}">
                    Lihat Produk Kami
                </a>
            </div>
        </div>
    </section>

    {{-- PROFIL USAHA --}}
    <section class="about-profile-section">
        <div class="container">
            <div class="about-profile-grid">
                <div class="about-profile-heading">
                    <span class="section-eyebrow">PROFIL USAHA</span>

                    <h2>
                        Kebutuhan Harian,
                        <span>Pelayanan Terbaik</span>
                    </h2>

                    <div class="about-heading-line"></div>
                </div>

                <div class="about-profile-description">
                    @foreach ($profil->paragraphs() as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN TOKO --}}
    <section class="about-benefits-section">
        <div class="container">
            <div class="about-section-heading">
                <span class="section-eyebrow">KEUNGGULAN KAMI</span>
                <h2>Mengapa Memilih Berkah Jaya?</h2>
                <p>
                    Kami berusaha memberikan pengalaman berbelanja
                    yang nyaman untuk kebutuhan sehari-hari.
                </p>
            </div>

            <div class="about-benefits-grid">
                <article class="about-benefit-card">
                    <div class="about-benefit-icon">Rp</div>
                    <h3>Harga Terjangkau</h3>
                    <p>
                        Pilihan kebutuhan pokok dengan harga
                        yang bersahabat untuk keluarga.
                    </p>
                </article>

                <article class="about-benefit-card">
                    <div class="about-benefit-icon">♡</div>
                    <h3>Pelayanan Ramah</h3>
                    <p>
                        Melayani pelanggan dengan sopan,
                        ramah, dan penuh perhatian.
                    </p>
                </article>

                <article class="about-benefit-card">
                    <div class="about-benefit-icon">◷</div>
                    <h3>Buka Setiap Hari</h3>
                    <p>
                        Senin sampai Minggu, pukul
                        <strong>{{ $profil->jam_buka }}</strong>.
                    </p>
                </article>

                <article class="about-benefit-card">
                    <div class="about-benefit-icon">✓</div>
                    <h3>Produk Berkualitas</h3>
                    <p>
                        Memperhatikan kondisi produk agar
                        kebutuhan pelanggan terpenuhi.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- VISI DAN MISI --}}
    <section class="about-vision-section">
        <div class="container">
            <div class="about-vision-heading">
                <span class="section-eyebrow">ARAH DAN TUJUAN</span>
                <h2>Visi dan Misi</h2>
            </div>

            <div class="about-vision-grid">
                <article class="about-vision-card">
                    <span class="about-vision-label">01 — VISI</span>
                    <h3>Menjadi Toko yang Dipercaya</h3>
                    <p>{{ $profil->visi }}</p>
                </article>

                <article class="about-vision-card">
                    <span class="about-vision-label">02 — MISI</span>
                    <h3>Melayani dengan Baik</h3>
                    <p>{{ $profil->misi }}</p>
                </article>
            </div>
        </div>
    </section>

    {{-- PENUTUP --}}
    <section class="about-contact-banner">
        <div class="container about-contact-content">
            <div>
                <span class="about-contact-eyebrow">
                    BERKAH JAYA
                </span>

                <h2>Kebutuhan Harian Anda, Prioritas Kami.</h2>

                <p>
                    Temukan berbagai kebutuhan pokok untuk keluarga Anda.
                </p>
            </div>

            <a class="btn-about-contact" href="{{ route('kontak') }}">
                Hubungi Kami
            </a>
        </div>
    </section>
@endsection
