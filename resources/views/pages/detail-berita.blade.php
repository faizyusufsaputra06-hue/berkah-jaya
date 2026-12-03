@extends('layouts.app')

@section('title', $article->judul)

@section('content')
    <section class="container py-5">
        <a href="{{ route('berita.index') }}" class="btn btn-outline-success mb-4">
            Kembali ke Berita
        </a>

        <div class="row g-4">
            <div class="col-lg-8">
                <article class="card border-0 shadow-sm p-4">
                    <div class="text-muted small mb-2">
                        Dipublikasikan pada {{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at?->translatedFormat('d F Y') }}
                    </div>

                    <h1 class="fw-bold mb-3">{{ $article->judul }}</h1>

                    @if ($article->gambar_url)
                        <img
                            src="{{ $article->gambar_url }}"
                            alt="{{ $article->judul }}"
                            class="img-fluid rounded mb-4"
                            style="max-height: 420px; object-fit: cover;"
                        >
                    @endif

                    @if ($article->ringkasan)
                        <p class="lead text-secondary">{{ $article->ringkasan }}</p>
                        <hr>
                    @endif

                    <div class="fs-6 lh-lg" style="white-space: pre-line;">{{ $article->isi }}</div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Berita Lainnya</h5>

                    @forelse ($others as $other)
                        <div class="mb-3 pb-3 border-bottom">
                            <a href="{{ route('berita.show', $other->slug) }}" class="fw-semibold text-success d-block mb-1">
                                {{ $other->judul }}
                            </a>
                            <small class="text-muted">
                                {{ $other->published_at?->translatedFormat('d F Y') ?? $other->created_at?->translatedFormat('d F Y') }}
                            </small>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada berita lainnya.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
