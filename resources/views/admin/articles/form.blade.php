@extends('admin.layouts.app')

@section('title', $article->exists ? 'Edit Artikel' : 'Tambah Artikel')
@section('page-title', $article->exists ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 820px;">
        <div class="card-body p-4">
            <form
                action="{{ $article->exists ? route('admin.artikel.update', $article) : route('admin.artikel.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($article->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="judul" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                        <input
                            id="judul"
                            type="text"
                            name="judul"
                            value="{{ old('judul', $article->judul) }}"
                            class="form-control @error('judul') is-invalid @enderror"
                            required
                        >
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="ringkasan" class="form-label fw-semibold">Ringkasan (opsional)</label>
                        <input
                            id="ringkasan"
                            type="text"
                            name="ringkasan"
                            value="{{ old('ringkasan', $article->ringkasan) }}"
                            class="form-control @error('ringkasan') is-invalid @enderror"
                            maxlength="300"
                        >
                        @error('ringkasan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="isi" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea
                            id="isi"
                            name="isi"
                            rows="8"
                            class="form-control @error('isi') is-invalid @enderror"
                            required
                        >{{ old('isi', $article->isi) }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="gambar" class="form-label fw-semibold">Gambar Sampul (opsional)</label>
                        <input
                            id="gambar"
                            type="file"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="form-control @error('gambar') is-invalid @enderror"
                        >
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($article->exists && $article->gambar_url)
                            <div class="mt-2">
                                <div class="small text-muted mb-1">Gambar saat ini:</div>
                                <img
                                    src="{{ $article->gambar_url }}"
                                    alt="{{ $article->judul }}"
                                    class="rounded border"
                                    style="max-height: 140px; object-fit: cover;"
                                >
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success fw-semibold">
                        {{ $article->exists ? 'Simpan Perubahan' : 'Simpan Artikel' }}
                    </button>
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
