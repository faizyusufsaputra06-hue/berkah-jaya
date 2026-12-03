@extends('admin.layouts.app')

@section('title', $isNew ? 'Buat Profil Perusahaan' : 'Edit Profil Perusahaan')
@section('page-title', $isNew ? 'Buat Profil Perusahaan' : 'Edit Profil Perusahaan')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 860px;">
        <div class="card-body p-4">
            <form
                action="{{ $isNew ? route('admin.profil.store') : route('admin.profil.update') }}"
                method="POST"
            >
                @csrf
                @if (! $isNew)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_usaha" class="form-label fw-semibold">Nama Usaha <span class="text-danger">*</span></label>
                        <input
                            id="nama_usaha"
                            type="text"
                            name="nama_usaha"
                            value="{{ old('nama_usaha', $profile->nama_usaha) }}"
                            class="form-control @error('nama_usaha') is-invalid @enderror"
                            required
                        >
                        @error('nama_usaha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tagline" class="form-label fw-semibold">Tagline</label>
                        <input
                            id="tagline"
                            type="text"
                            name="tagline"
                            value="{{ old('tagline', $profile->tagline) }}"
                            class="form-control @error('tagline') is-invalid @enderror"
                        >
                        @error('tagline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Usaha <span class="text-danger">*</span></label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            class="form-control @error('deskripsi') is-invalid @enderror"
                            required
                        >{{ old('deskripsi', $profile->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="visi" class="form-label fw-semibold">Visi <span class="text-danger">*</span></label>
                        <textarea
                            id="visi"
                            name="visi"
                            rows="3"
                            class="form-control @error('visi') is-invalid @enderror"
                            required
                        >{{ old('visi', $profile->visi) }}</textarea>
                        @error('visi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="misi" class="form-label fw-semibold">Misi <span class="text-danger">*</span></label>
                        <textarea
                            id="misi"
                            name="misi"
                            rows="3"
                            class="form-control @error('misi') is-invalid @enderror"
                            required
                        >{{ old('misi', $profile->misi) }}</textarea>
                        @error('misi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="alamat" class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <input
                            id="alamat"
                            type="text"
                            name="alamat"
                            value="{{ old('alamat', $profile->alamat) }}"
                            class="form-control @error('alamat') is-invalid @enderror"
                            required
                        >
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jam_buka" class="form-label fw-semibold">Jam Buka <span class="text-danger">*</span></label>
                        <input
                            id="jam_buka"
                            type="text"
                            name="jam_buka"
                            value="{{ old('jam_buka', $profile->jam_buka) }}"
                            class="form-control @error('jam_buka') is-invalid @enderror"
                            placeholder="06.00–22.00"
                            required
                        >
                        @error('jam_buka')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="telepon" class="form-label fw-semibold">Telepon <span class="text-danger">*</span></label>
                        <input
                            id="telepon"
                            type="text"
                            name="telepon"
                            value="{{ old('telepon', $profile->telepon) }}"
                            class="form-control @error('telepon') is-invalid @enderror"
                            required
                        >
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                        <input
                            id="whatsapp"
                            type="text"
                            name="whatsapp"
                            value="{{ old('whatsapp', $profile->whatsapp) }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"
                            placeholder="6281331975107"
                            required
                        >
                        <div class="form-text">Hanya angka, awali kode negara (contoh: 62813...).</div>
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $profile->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="maps_url" class="form-label fw-semibold">Link Google Maps (opsional)</label>
                        <input
                            id="maps_url"
                            type="url"
                            name="maps_url"
                            value="{{ old('maps_url', $profile->maps_url) }}"
                            class="form-control @error('maps_url') is-invalid @enderror"
                            placeholder="https://www.google.com/maps/..."
                        >
                        @error('maps_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success fw-semibold">
                        {{ $isNew ? 'Buat Profil' : 'Simpan Perubahan' }}
                    </button>
                    <a href="{{ route('admin.profil.show') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
