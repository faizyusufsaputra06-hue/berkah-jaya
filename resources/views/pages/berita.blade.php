@extends('layouts.app')

@section('title', 'Berita & Info')

@section('content')
    <section class="container py-5 news-section">
        <div class="text-center mb-5">
            <span class="badge text-bg-success mb-2">BERKAH JAYA</span>
            <h1 class="fw-bold">Berita &amp; Informasi Toko</h1>
            <p class="text-secondary">
                Kabar terbaru, tips seputar sembako, dan informasi layanan {{ $profil->nama_usaha }}.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                        @if ($article->gambar_url)
                            <img
                                src="{{ $article->gambar_url }}"
                                alt="{{ $article->judul }}"
                                class="card-img-top"
                                style="height: 210px; object-fit: cover;"
                                loading="lazy"
                            >
                        @endif

                        <div class="card-body d-flex flex-column">
                            <small class="text-muted mb-2">
                                {{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at?->translatedFormat('d F Y') }}
                            </small>

                            <h5 class="card-title fw-bold">
                                {{ $article->judul }}
                            </h5>

                            <p class="card-text text-secondary small mb-3">
                                {{ $article->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($article->isi), 120) }}
                            </p>

                            <a
                                href="{{ route('berita.show', $article->slug) }}"
                                class="btn btn-outline-success mt-auto align-self-start"
                            >
                                Baca Selengkapnya
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada berita atau artikel yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            <nav class="mt-4" aria-label="Navigasi halaman berita">
                {{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </section>
@endsection
