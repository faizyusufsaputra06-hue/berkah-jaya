@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <section class="container py-5">
        <div class="text-center mb-5">
            <span class="badge text-bg-success mb-2">BERKAH JAYA</span>
            <h1 class="fw-bold">Galeri Toko</h1>
            <p class="text-secondary">
                Dokumentasi suasana toko dan pelayanan {{ $profil->nama_usaha }}.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($galleries as $gallery)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img
                            src="{{ $gallery->gambar_url }}"
                            alt="{{ $gallery->judul }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                            loading="lazy"
                        >
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $gallery->judul }}</h6>
                            @if ($gallery->deskripsi)
                                <p class="text-secondary small mb-0">{{ $gallery->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada foto di galeri.</p>
                </div>
            @endforelse
        </div>

        @if ($galleries->hasPages())
            <nav class="mt-4" aria-label="Navigasi halaman galeri">
                {{ $galleries->onEachSide(1)->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </section>
@endsection
