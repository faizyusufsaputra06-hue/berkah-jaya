@extends('admin.layouts.app')

@section('title', 'Pesanan Pembeli')
@section('page-title', 'Pesanan Pembeli')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form action="{{ route('admin.pesanan.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control form-control-sm"
                    placeholder="Cari kode, nama, atau telepon..."
                >
                <select name="status" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-success btn-sm">Filter</button>
                @if ($q !== '' || $status !== '')
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pembeli</th>
                        <th>Pengambilan / Pembayaran</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-bold text-success">{{ $order->kode_pesanan }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->nama_pembeli }}</div>
                                <div class="small text-muted">{{ $order->telepon }}</div>
                            </td>
                            <td class="small">
                                <div>{{ $order->pickupLabel() }}</div>
                                <div class="text-muted">{{ $order->paymentLabel() }} ({{ $order->items_count }} item)</div>
                            </td>
                            <td class="text-end fw-semibold">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge {{ $order->statusBadgeClass() }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pesanan.show', $order) }}" class="btn btn-outline-success btn-sm">
                                    Detail
                                </a>
                                <form
                                    action="{{ route('admin.pesanan.destroy', $order) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus data pesanan {{ $order->kode_pesanan }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="card-footer bg-white">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
