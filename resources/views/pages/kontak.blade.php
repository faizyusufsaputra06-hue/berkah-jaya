@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
    <section class="contact-section">
        <div class="container py-5">
            {{-- Judul --}}
            <div class="contact-heading mb-4">
                <span class="contact-label">BERKAH JAYA</span>
                <h1>Kontak <span>Kami</span></h1>
                <p>
                    Kami siap membantu Anda. Hubungi {{ $profil->nama_usaha }} untuk pertanyaan,
                    kritik, saran, atau informasi lebih lanjut mengenai produk.
                </p>
            </div>

            <div class="row g-4">
                {{-- Bagian kiri: informasi dan formulir --}}
                <div class="col-lg-8">
                    <div class="row g-3 mb-4">
                        {{-- WhatsApp --}}
                        <div class="col-sm-6 col-md-4">
                            <a
                                class="contact-card contact-card-link"
                                href="https://wa.me/{{ $profil->whatsapp }}"
                                target="_blank"
                                rel="noopener"
                            >
                                <div class="contact-icon">◉</div>
                                <h6>WhatsApp</h6>
                                <p>{{ $profil->telepon }}</p>
                                <small>Chat langsung dengan kami<br>Setiap hari, {{ $profil->jam_buka }}</small>
                            </a>
                        </div>

                        {{-- Email --}}
                        <div class="col-sm-6 col-md-4">
                            <a
                                class="contact-card contact-card-link"
                                href="mailto:{{ $profil->email }}"
                            >
                                <div class="contact-icon">✉</div>
                                <h6>Email</h6>
                                <p class="email-text">{{ $profil->email }}</p>
                                <small>Kirim pertanyaan<br>kepada kami</small>
                            </a>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-sm-6 col-md-4">
                            <a
                                class="contact-card contact-card-link"
                                href="{{ $profil->maps_url ?: '#' }}"
                                @if ($profil->maps_url) target="_blank" rel="noopener" @endif
                            >
                                <div class="contact-icon">⌖</div>
                                <h6>Alamat</h6>
                                <p>{{ $profil->alamat }}</p>
                                <small>Klik untuk melihat<br>lokasi di Google Maps</small>
                            </a>
                        </div>
                    </div>

                    {{-- Tombol Hubungi Kami --}}
                    <div class="text-center mb-4">
                        <a
                            class="btn btn-contact"
                            href="https://wa.me/{{ $profil->whatsapp }}?text={{ rawurlencode('Halo ' . $profil->nama_usaha . ', saya ingin bertanya.') }}"
                            target="_blank"
                            rel="noopener"
                        >
                            Hubungi Kami melalui WhatsApp
                        </a>
                    </div>

                    {{-- Formulir pesan --}}
                    <div class="contact-form-card">
                        <div class="form-heading">
                            <div class="form-icon">☏</div>
                            <div>
                                <h3>Kirim Pesan</h3>
                                <p>Isi formulir berikut untuk menghubungi kami.</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                <div class="fw-semibold">{{ session('success') }}</div>
                                @if (session('wa_url'))
                                    <div class="mt-2">
                                        <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                            Lanjutkan ke WhatsApp
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('kontak.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input
                                        class="form-control @error('nama') is-invalid @enderror"
                                        id="nama"
                                        name="nama"
                                        type="text"
                                        value="{{ old('nama') }}"
                                        placeholder="Nama Anda"
                                        required
                                    >
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <input
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        placeholder="Email Anda"
                                        required
                                    >
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <input
                                        class="form-control @error('telepon') is-invalid @enderror"
                                        id="telepon"
                                        name="telepon"
                                        type="tel"
                                        value="{{ old('telepon') }}"
                                        placeholder="Nomor Telepon"
                                        required
                                    >
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <select class="form-select @error('subjek') is-invalid @enderror" id="subjek" name="subjek" required>
                                        <option value="">Pilih Subjek</option>
                                        @foreach (['Informasi Produk', 'Pertanyaan Harga', 'Ketersediaan Stok', 'Kritik dan Saran', 'Lainnya'] as $opt)
                                            <option value="{{ $opt }}" {{ old('subjek') === $opt ? 'selected' : '' }}>
                                                {{ $opt }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subjek')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <textarea
                                        class="form-control @error('pesan') is-invalid @enderror"
                                        id="pesan"
                                        name="pesan"
                                        rows="5"
                                        placeholder="Tuliskan pesan Anda..."
                                        required
                                    >{{ old('pesan') }}</textarea>
                                    @error('pesan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-contact" type="submit">
                                        Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
