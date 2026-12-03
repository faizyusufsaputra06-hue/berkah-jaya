@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Produk</div>
                    <div class="h3 fw-bold text-success mb-1">{{ $stats['produk'] }}</div>
                    <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none">Kelola produk</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Artikel / Berita</div>
                    <div class="h3 fw-bold text-primary mb-1">{{ $stats['artikel'] }}</div>
                    <a href="{{ route('admin.artikel.index') }}" class="small text-decoration-none">Kelola artikel</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Foto Galeri</div>
                    <div class="h3 fw-bold text-info mb-1">{{ $stats['galeri'] }}</div>
                    <a href="{{ route('admin.galeri.index') }}" class="small text-decoration-none">Kelola galeri</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pesanan Baru</div>
                    <div class="h3 fw-bold text-warning mb-1">{{ $stats['pesanan'] }}</div>
                    <a href="{{ route('admin.pesanan.index') }}" class="small text-decoration-none">Kelola pesanan</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pesan Belum Dibaca</div>
                    <div class="h3 fw-bold text-danger mb-1">{{ $stats['pesan'] }}</div>
                    <a href="{{ route('admin.pesan.index') }}" class="small text-decoration-none">Lihat pesan</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Profil Perusahaan</div>
                    <div class="h3 fw-bold text-secondary mb-1">{{ $stats['profil'] > 0 ? 'Aktif' : 'Default' }}</div>
                    <a href="{{ route('admin.profil.show') }}" class="small text-decoration-none">Kelola profil</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Stok Semua Produk</div>
                        <div class="h4 fw-bold mb-0">{{ number_format($totalStok, 0, ',', '.') }} unit</div>
                    </div>
                    <a href="{{ route('admin.laporan.produk') }}" class="btn btn-outline-success btn-sm">Laporan Produk</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Estimasi Nilai Persediaan</div>
                        <div class="h4 fw-bold text-success mb-0">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('admin.laporan.produk.pdf') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">Export PDF</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Stok Menipis (&le; 30)</span>
                    <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none">Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stokMenipis as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.produk.edit', $item) }}" class="text-decoration-none fw-semibold">
                                            {{ $item->nama_produk }}
                                        </a>
                                    </td>
                                    <td class="text-muted small">{{ $item->kategori }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $item->stok <= 10 ? 'text-bg-danger' : 'text-bg-warning' }}">
                                            {{ $item->stok }} {{ $item->satuan }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Semua stok produk dalam kondisi aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Pesan Masuk Terbaru</span>
                    <a href="{{ route('admin.pesan.index') }}" class="small text-decoration-none">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($pesanTerbaru as $msg)
                        <a href="{{ route('admin.pesan.show', $msg) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">
                                    {{ $msg->nama }}
                                    @if (! $msg->dibaca)
                                        <span class="badge text-bg-danger ms-1">Baru</span>
                                    @endif
                                </span>
                                <small class="text-muted">{{ $msg->created_at?->diffForHumans() }}</small>
                            </div>
                            <div class="small text-muted">{{ $msg->subjek }}</div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted">Belum ada pesan masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Pesanan Pembeli Terbaru</span>
                    <a href="{{ route('admin.pesanan.index') }}" class="small text-decoration-none">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($pesananTerbaru as $order)
                        <a href="{{ route('admin.pesanan.show', $order) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">
                                    {{ $order->kode_pesanan }} &mdash; {{ $order->nama_pembeli }}
                                </span>
                                <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                            </div>
                            <div class="small text-muted">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }} &bull; {{ $order->created_at?->diffForHumans() }}
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted">Belum ada pesanan masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Artikel Terbaru</span>
                    <a href="{{ route('admin.artikel.create') }}" class="btn btn-success btn-sm">+ Tambah Artikel</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($artikelTerbaru as $artikel)
                                <tr>
                                    <td class="fw-semibold">{{ $artikel->judul }}</td>
                                    <td>
                                        <span class="badge {{ $artikel->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $artikel->status === 'published' ? 'Published' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $artikel->created_at?->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
