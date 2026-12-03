@extends('admin.layouts.app')

@section('title', 'Detail Pesanan ' . $order->kode_pesanan)
@section('page-title', 'Detail Pesanan ' . $order->kode_pesanan)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar Pesanan</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-success mb-0">{{ $order->kode_pesanan }}</h5>
                        <small class="text-muted">Dibuat pada {{ $order->created_at?->format('d F Y, H:i') }}</small>
                    </div>
                    <span class="badge {{ $order->statusBadgeClass() }} fs-6">
                        {{ $order->statusLabel() }}
                    </span>
                </div>

                <div class="card-body">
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
                                <div class="text-muted">Catatan Pembeli</div>
                                <div>{{ $order->catatan }}</div>
                            </div>
                        @endif
                    </div>

                    <h6 class="fw-bold mb-3">Item Pesanan</h6>
                    <div class="table-responsive">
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
                                    <th colspan="3" class="text-end">Total</th>
                                    <th class="text-end text-success fs-5">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-3">
                <h6 class="fw-bold mb-3">Ubah Status Pesanan</h6>
                <form action="{{ route('admin.pesanan.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Jika status diubah menjadi Dibatalkan, stok produk akan dikembalikan otomatis.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        Simpan Status
                    </button>
                </form>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h6 class="fw-bold mb-2">Hapus Pesanan</h6>
                <p class="small text-muted mb-3">Hapus permanen riwayat pesanan ini dari daftar.</p>
                <form
                    action="{{ route('admin.pesanan.destroy', $order) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus permanen pesanan {{ $order->kode_pesanan }}?')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">Hapus Pesanan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
