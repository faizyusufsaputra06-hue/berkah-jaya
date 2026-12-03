@extends('admin.layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form action="{{ route('admin.produk.index') }}" method="GET" class="d-flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control form-control-sm"
                    placeholder="Cari nama atau kategori..."
                >
                <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.produk.create') }}" class="btn btn-success btn-sm fw-semibold">
                + Tambah Produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 72px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img
                                    src="{{ $product->gambar_url }}"
                                    alt="{{ $product->nama_produk }}"
                                    class="rounded border bg-white"
                                    style="width: 56px; height: 56px; object-fit: contain;"
                                >
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->nama_produk }}</div>
                                <div class="text-muted small text-truncate" style="max-width: 280px;">
                                    {{ $product->deskripsi }}
                                </div>
                            </td>
                            <td><span class="badge text-bg-light border text-dark">{{ $product->kategori }}</span></td>
                            <td class="fw-semibold text-success">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td>{{ $product->stok }} {{ $product->satuan }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.produk.edit', $product) }}" class="btn btn-outline-primary btn-sm">
                                    Edit
                                </a>
                                <form
                                    action="{{ route('admin.produk.destroy', $product) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus produk {{ addslashes($product->nama_produk) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data produk{{ $q !== '' ? ' untuk kata kunci "' . $q . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="card-footer bg-white">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
