@extends('admin.layouts.app')

@section('title', $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')
@section('page-title', $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 680px;">
        <div class="card-body p-4">
            <form
                action="{{ $gallery->exists ? route('admin.galeri.update', $gallery) : route('admin.galeri.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($gallery->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
                    <input
                        id="judul"
                        type="text"
                        name="judul"
                        value="{{ old('judul', $gallery->judul) }}"
                        class="form-control @error('judul') is-invalid @enderror"
                        required
                    >
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi (opsional)</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                    >{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="gambar" class="form-label fw-semibold">
                        File Foto
                        @if (! $gallery->exists)
                            <span class="text-danger">*</span>
                        @endif
                    </label>
                    <input
                        id="gambar"
                        type="file"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp,image/*"
                        class="form-control @error('gambar') is-invalid @enderror"
                        {{ $gallery->exists ? '' : 'required' }}
                    >
                    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($gallery->exists && $gallery->gambar)
                        <div class="mt-2">
                            <div class="small text-muted mb-1">Foto saat ini:</div>
                            <img
                                src="{{ $gallery->gambar_url }}"
                                alt="{{ $gallery->judul }}"
                                class="rounded border"
                                style="max-height: 160px; object-fit: cover;"
                            >
                        </div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success fw-semibold">
                        {{ $gallery->exists ? 'Simpan Perubahan' : 'Simpan Foto' }}
                    </button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
