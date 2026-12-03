@extends('layouts.app')

@section('title', 'Checkout Pembelian')

@section('content')
    <section class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="fw-bold mb-1">Checkout Pembelian</h1>
                <p class="text-secondary mb-0">Lengkapi data pembeli untuk menyelesaikan pesanan di {{ $profil->nama_usaha }}.</p>
            </div>
            <a href="{{ route('keranjang.index') }}" class="btn btn-outline-success">Kembali ke Keranjang</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1">Periksa kembali data pembelian Anda:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Data Pembeli &amp; Pengambilan</h5>

                    <form action="{{ route('checkout.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama_pembeli" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input
                                id="nama_pembeli"
                                type="text"
                                name="nama_pembeli"
                                value="{{ old('nama_pembeli') }}"
                                class="form-control @error('nama_pembeli') is-invalid @enderror"
                                placeholder="Masukkan nama Anda"
                                required
                            >
                            @error('nama_pembeli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input
                                id="telepon"
                                type="tel"
                                name="telepon"
                                value="{{ old('telepon') }}"
                                class="form-control @error('telepon') is-invalid @enderror"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="metode_pengambilan" class="form-label fw-semibold">Metode Pengambilan <span class="text-danger">*</span></label>
                            <select
                                id="metode_pengambilan"
                                name="metode_pengambilan"
                                class="form-select @error('metode_pengambilan') is-invalid @enderror"
                                required
                            >
                                @foreach ($pickupMethods as $key => $label)
                                    <option value="{{ $key }}" {{ old('metode_pengambilan', 'ambil_di_toko') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('metode_pengambilan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="alamatWrapper">
                            <label for="alamat" class="form-label fw-semibold">
                                Alamat Pengantaran
                                <span class="text-danger" id="alamatRequiredMark" style="display: none;">*</span>
                            </label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="3"
                                class="form-control @error('alamat') is-invalid @enderror"
                                placeholder="Wajib diisi jika memilih Diantar ke Alamat"
                            >{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select
                                id="metode_pembayaran"
                                name="metode_pembayaran"
                                class="form-select @error('metode_pembayaran') is-invalid @enderror"
                                required
                            >
                                @foreach ($paymentMethods as $key => $label)
                                    <option value="{{ $key }}" {{ old('metode_pembayaran', 'tunai') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('metode_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-semibold">Catatan (opsional)</label>
                            <textarea
                                id="catatan"
                                name="catatan"
                                rows="2"
                                class="form-control @error('catatan') is-invalid @enderror"
                                placeholder="Contoh: Ambil jam 10 pagi / minta kantong plastik terpisah"
                            >{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                            Buat Pesanan Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                    <ul class="list-group list-group-flush mb-3">
                        @foreach ($items as $item)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">{{ $item['product']->nama_produk }}</div>
                                    <small class="text-muted">
                                        {{ $item['qty'] }} {{ $item['product']->satuan }} &times; Rp {{ number_format($item['product']->harga, 0, ',', '.') }}
                                    </small>
                                </div>
                                <span class="fw-semibold">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="h4 fw-bold text-success mb-0">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const pickupSelect = document.getElementById('metode_pengambilan');
            const alamatInput = document.getElementById('alamat');
            const requiredMark = document.getElementById('alamatRequiredMark');

            function syncAlamat() {
                const isDelivery = pickupSelect.value === 'antar';
                requiredMark.style.display = isDelivery ? 'inline' : 'none';
                alamatInput.required = isDelivery;
            }

            pickupSelect.addEventListener('change', syncAlamat);
            syncAlamat();
        })();
    </script>
@endsection
