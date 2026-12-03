@extends('layouts.app')

@section('title', $product->nama_produk)

@section('content')
    <section class="container py-5">
        <a class="btn btn-outline-success mb-4" href="{{ route('produk') }}">
            Kembali ke Produk
        </a>

        @if (session('success'))
            <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
                <span>{{ session('success') }}</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('keranjang.index') }}" class="btn btn-outline-success btn-sm">Lihat Keranjang</a>
                    <a href="{{ route('checkout.index') }}" class="btn btn-success btn-sm">Checkout</a>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center">
                <img
                    class="img-fluid rounded border bg-white p-3"
                    src="{{ asset('images/produk/' . $product->gambar) }}"
                    alt="{{ $product->nama_produk }}"
                    style="max-height: 400px; object-fit: contain;"
                >
            </div>

            <div class="col-md-7">
                <span class="badge text-bg-success mb-2">
                    {{ $product->kategori }}
                </span>

                <h1 class="fw-bold">{{ $product->nama_produk }}</h1>

                <h3 class="text-success fw-bold my-3">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                    <small class="text-muted fs-6 fw-normal">/ {{ $product->satuan }}</small>
                </h3>

                <p>{{ $product->deskripsi }}</p>

                <p class="mb-4">
                    <strong>Stok:</strong>
                    @if ($product->stok > 0)
                        <span class="text-success fw-semibold">{{ $product->stok }} {{ $product->satuan }}</span>
                    @else
                        <span class="text-danger fw-semibold">Habis</span>
                    @endif
                </p>

                @if ($product->stok > 0)
                    <form action="{{ route('keranjang.add', $product) }}" method="POST" class="card border-0 bg-light p-3">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-sm-4">
                                <label for="qty" class="form-label fw-semibold small mb-1">
                                    Jumlah ({{ $product->satuan }})
                                </label>
                                <input
                                    id="qty"
                                    type="number"
                                    name="qty"
                                    value="{{ old('qty', 1) }}"
                                    min="1"
                                    max="{{ $product->stok }}"
                                    class="form-control @error('qty') is-invalid @enderror"
                                    required
                                >
                                @error('qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-8 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-outline-success fw-semibold flex-grow-1">
                                    + Tambah ke Keranjang
                                </button>
                                <button type="submit" name="buy_now" value="1" class="btn btn-success fw-semibold flex-grow-1">
                                    Beli Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        Maaf, stok produk ini sedang habis.
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
