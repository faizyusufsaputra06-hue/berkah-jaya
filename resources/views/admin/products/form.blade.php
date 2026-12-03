@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 780px;">
        <div class="card-body p-4">
            <form
                action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($product->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            id="nama_produk"
                            type="text"
                            name="nama_produk"
                            value="{{ old('nama_produk', $product->nama_produk) }}"
                            class="form-control @error('nama_produk') is-invalid @enderror"
                            required
                        >
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <input
                            id="kategori"
                            type="text"
                            name="kategori"
                            list="kategori-list"
                            value="{{ old('kategori', $product->kategori) }}"
                            class="form-control @error('kategori') is-invalid @enderror"
                            placeholder="Contoh: Beras, Minyak, Gula"
                            required
                        >
                        <datalist id="kategori-list">
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat }}">
                            @endforeach
                        </datalist>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input
                            id="harga"
                            type="number"
                            step="1"
                            min="0"
                            name="harga"
                            value="{{ old('harga', $product->exists ? (int) $product->harga : '') }}"
                            class="form-control @error('harga') is-invalid @enderror"
                            required
                        >
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input
                            id="stok"
                            type="number"
                            min="0"
                            name="stok"
                            value="{{ old('stok', $product->stok) }}"
                            class="form-control @error('stok') is-invalid @enderror"
                            required
                        >
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="satuan" class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                        <input
                            id="satuan"
                            type="text"
                            name="satuan"
                            value="{{ old('satuan', $product->satuan) }}"
                            class="form-control @error('satuan') is-invalid @enderror"
                            placeholder="kg, liter, bungkus"
                            required
                        >
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            class="form-control @error('deskripsi') is-invalid @enderror"
                            required
                        >{{ old('deskripsi', $product->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="gambar" class="form-label fw-semibold">
                            Gambar Produk
                            @if (! $product->exists)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input
                            id="gambar"
                            type="file"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="form-control @error('gambar') is-invalid @enderror"
                            {{ $product->exists ? '' : 'required' }}
                        >
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</div>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($product->exists && $product->gambar)
                            <div class="mt-2">
                                <div class="small text-muted mb-1">Gambar saat ini:</div>
                                <img
                                    src="{{ $product->gambar_url }}"
                                    alt="{{ $product->nama_produk }}"
                                    class="rounded border p-1 bg-white"
                                    style="max-height: 120px; object-fit: contain;"
                                >
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success fw-semibold">
                        {{ $product->exists ? 'Simpan Perubahan' : 'Simpan Produk' }}
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
