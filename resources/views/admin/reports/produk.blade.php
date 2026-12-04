@extends('admin.layouts.app')

@section('title', 'Laporan Produk')
@section('page-title', 'Laporan Data Produk')

@section('content')
    <div class="d-none d-print-block mb-3 border-bottom pb-2">
        <h4 class="fw-bold mb-0">LAPORAN DATA PRODUK &mdash; Berkah Jaya</h4>
        <div class="small text-muted">
            Kategori: {{ $kategori !== '' ? $kategori : 'Semua Kategori' }} &bull; Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4 d-print-none">
        <div class="card-body d-flex flex-wrap gap-3 justify-content-between align-items-end">
            <form action="{{ route('admin.laporan.produk') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-end">
                <div>
                    <label for="kategori" class="form-label small fw-semibold mb-1">Filter Kategori</label>
                    <select id="kategori" name="kategori" class="form-select form-select-sm" style="min-width: 220px;">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-outline-success btn-sm">Terapkan</button>
                @if ($kategori !== '')
                    <a href="{{ route('admin.laporan.produk') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm fw-semibold">
                    Cetak / Simpan PDF
                </button>
                <a
                    href="{{ route('admin.laporan.produk.pdf', $kategori !== '' ? ['kategori' => $kategori] : []) }}"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-danger btn-sm fw-semibold"
                >
                    Export PDF (DomPDF)
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Jenis Produk</div>
                    <div class="h4 fw-bold mb-0">{{ $totalItem }} item</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Stok</div>
                    <div class="h4 fw-bold mb-0">{{ number_format($totalStok, 0, ',', '.') }} unit</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Nilai Persediaan</div>
                    <div class="h4 fw-bold text-success mb-0">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th>Satuan</th>
                        <th class="text-end">Subtotal Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $i => $product)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $product->nama_produk }}</td>
                            <td>{{ $product->kategori }}</td>
                            <td class="text-end">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($product->stok, 0, ',', '.') }}</td>
                            <td>{{ $product->satuan }}</td>
                            <td class="text-end fw-semibold">
                                Rp {{ number_format($product->harga * $product->stok, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($products->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="4" class="text-end">Total</td>
                            <td class="text-end">{{ number_format($totalStok, 0, ',', '.') }}</td>
                            <td></td>
                            <td class="text-end text-success">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
