@extends('layouts.app')

@section('title', 'Pesanan ' . $order->kode_pesanan)

@section('content')
    <section class="container py-5">
        <div class="mx-auto" style="max-width: 780px;">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <small class="text-muted d-block">Kode Pesanan</small>
                        <h4 class="fw-bold text-success mb-0">{{ $order->kode_pesanan }}</h4>
                    </div>
                    <span class="badge {{ $order->statusBadgeClass() }} fs-6">
                        {{ $order->statusLabel() }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3 mb-4 pb-3 border-bottom small">
                        <div class="col-sm-6">
                            <div class="text-muted">Nama Pembeli</div>
                            <div class="fw-semibold">{{ $order->nama_pembeli }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Telepon / WhatsApp</div>
                            <div class="fw-semibold">{{ $order->telepon }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Metode Pengambilan</div>
                            <div class="fw-semibold">{{ $order->pickupLabel() }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Metode Pembayaran</div>
                            <div class="fw-semibold">{{ $order->paymentLabel() }}</div>
                        </div>
                        @if ($order->alamat)
                            <div class="col-12">
                                <div class="text-muted">Alamat Pengantaran</div>
                                <div class="fw-semibold">{{ $order->alamat }}</div>
                            </div>
                        @endif
                        @if ($order->catatan)
                            <div class="col-12">
                                <div class="text-muted">Catatan</div>
                                <div>{{ $order->catatan }}</div>
                            </div>
                        @endif
                    </div>

                    <h6 class="fw-bold mb-3">Rincian Produk</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>{{ $item->nama_produk }}</td>
                                        <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item->qty }} {{ $item->satuan }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Pembayaran</th>
                                    <th class="text-end text-success fs-5">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-between">
                        <a href="{{ route('produk') }}" class="btn btn-outline-success">
                            Belanja Lagi
                        </a>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-semibold">
                            Konfirmasi Pesanan via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
