@extends('admin.layouts.app')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Kelola foto-foto toko yang ditampilkan pada halaman Galeri.</p>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-success btn-sm fw-semibold">
            + Tambah Foto
        </a>
    </div>

    <div class="row g-3">
        @forelse ($galleries as $gallery)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <img
                        src="{{ $gallery->gambar_url }}"
                        alt="{{ $gallery->judul }}"
                        class="card-img-top"
                        style="height: 180px; object-fit: cover;"
                    >
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">{{ $gallery->judul }}</h6>
                        @if ($gallery->deskripsi)
                            <p class="text-muted small mb-3">{{ $gallery->deskripsi }}</p>
                        @endif
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('admin.galeri.edit', $gallery) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                                Edit
                            </a>
                            <form
                                action="{{ route('admin.galeri.destroy', $gallery) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus foto galeri ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center text-muted py-5">
                        Belum ada foto di galeri.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($galleries->hasPages())
        <div class="mt-4">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
