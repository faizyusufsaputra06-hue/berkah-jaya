@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <section class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="fw-bold mb-1">Keranjang Belanja</h1>
                <p class="text-secondary mb-0">Periksa kembali barang belanjaan Anda sebelum melanjutkan ke checkout.</p>
            </div>
            <a href="{{ route('produk') }}" class="btn btn-outline-success">Lanjut Belanja</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if ($adjusted)
            <div class="alert alert-warning" role="alert">
                Sebagian jumlah produk di keranjang telah disesuaikan otomatis mengikuti stok terbaru.
            </div>
        @endif

        @if ($items === [])
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <h5 class="fw-bold mb-2">Keranjang Belanja Masih Kosong</h5>
                    <p class="text-muted mb-4">Silakan pilih kebutuhan pokok yang ingin Anda beli di halaman produk.</p>
                    <a href="{{ route('produk') }}" class="btn btn-success fw-semibold">Lihat Daftar Produk</a>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th style="width: 170px;">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        @php($product = $item['product'])
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img
                                                        src="{{ $product->gambar_url }}"
                                                        alt="{{ $product->nama_produk }}"
                                                        class="rounded border bg-white p-1"
                                                        style="width: 56px; height: 56px; object-fit: contain;"
                                                    >
                                                    <div>
                                                        <a href="{{ route('produk.detail', $product->id) }}" class="fw-semibold text-dark">
                                                            {{ $product->nama_produk }}
                                                        </a>
                                                        <div class="small text-muted">
                                                            Stok tersedia: {{ $product->stok }} {{ $product->satuan }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                                                <div class="small text-muted">/ {{ $product->satuan }}</div>
                                            </td>
                                            <td>
                                                <form action="{{ route('keranjang.update', $product) }}" method="POST" class="d-flex gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input
                                                        type="number"
                                                        name="qty"
                                                        value="{{ $item['qty'] }}"
                                                        min="1"
                                                        max="{{ $product->stok }}"
                                                        class="form-control form-control-sm"
                                                    >
                                                    <button type="submit" class="btn btn-outline-success btn-sm">Ubah</button>
                                                </form>
                                            </td>
                                            <td class="text-end fw-semibold text-success">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </td>
                                            <td class="text-end">
                                                <form action="{{ route('keranjang.remove', $product) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                        &times;
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-end">
                            <form action="{{ route('keranjang.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-secondary btn-sm">Kosongkan Keranjang</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Item</span>
                            <span class="fw-semibold">{{ collect($items)->sum('qty') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Total Harga</span>
                            <span class="h4 fw-bold text-success mb-0">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-success w-100 fw-semibold py-2">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
