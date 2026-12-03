@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <section class="container py-5">
        <div class="text-center mb-4">
            <span class="badge text-bg-success mb-2">BERKAH JAYA</span>
            <h1 class="fw-bold">Produk Sembako</h1>
            <p class="text-secondary">
                Temukan kebutuhan harian keluarga Anda dan langsung pesan secara online.
            </p>
        </div>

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

        <form action="{{ route('produk') }}" method="GET" class="row g-2 align-items-center mb-4">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control"
                    placeholder="Cari nama produk..."
                >
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-grow-1">Cari</button>
                @if ($q !== '' || $kategori !== '')
                    <a href="{{ route('produk') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <div class="product-image-wrap">
                            <img
                                class="product-image"
                                src="{{ asset('images/produk/' . $product->gambar) }}"
                                alt="{{ $product->nama_produk }}"
                                loading="lazy"
                            >
                        </div>

                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-success align-self-start mb-2">
                                {{ $product->kategori }}
                            </span>

                            <h5 class="product-name">
                                {{ $product->nama_produk }}
                            </h5>

                            <p class="product-price">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>

                            <p class="text-secondary small mb-3">
                                @if ($product->stok > 0)
                                    Stok: {{ $product->stok }} {{ $product->satuan }}
                                @else
                                    <span class="text-danger fw-semibold">Stok habis</span>
                                @endif
                            </p>

                            <div class="mt-auto d-grid gap-2">
                                @if ($product->stok > 0)
                                    <form action="{{ route('keranjang.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                            + Tambah ke Keranjang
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
            @empty
                <div class="col-12 text-center py-5">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse
        </div>

        {{-- Informasi jumlah produk --}}
        @if ($products->total() > 0)
            <p class="text-secondary small text-center mt-4 mb-2">
                Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
                dari {{ $products->total() }} produk
            </p>
        @endif

        {{-- Pagination --}}
        @if ($products->hasPages())
            <nav class="mt-3" aria-label="Navigasi halaman produk">
                {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </section>
@endsection
