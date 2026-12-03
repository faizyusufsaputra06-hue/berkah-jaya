@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan')
@section('page-title', 'Profil Perusahaan')

@section('content')
    @if ($profile)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0">{{ $profile->nama_usaha }}</h5>
                    @if ($profile->tagline)
                        <small class="text-muted">{{ $profile->tagline }}</small>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.profil.edit') }}" class="btn btn-primary btn-sm fw-semibold">
                        Edit Profil
                    </a>
                    <form
                        action="{{ route('admin.profil.destroy') }}"
                        method="POST"
                        onsubmit="return confirm('Hapus data profil perusahaan? Website akan memakai data bawaan sampai profil dibuat lagi.')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Profil</button>
                    </form>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-success">Deskripsi Usaha</h6>
                        <p class="text-muted mb-4" style="white-space: pre-line;">{{ $profile->deskripsi }}</p>

                        <h6 class="fw-bold text-success">Visi</h6>
                        <p class="text-muted mb-4">{{ $profile->visi }}</p>

                        <h6 class="fw-bold text-success">Misi</h6>
                        <p class="text-muted mb-0">{{ $profile->misi }}</p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-success">Informasi Kontak</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th class="text-muted ps-0" style="width: 130px;">Alamat</th>
                                <td>{{ $profile->alamat }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Telepon</th>
                                <td>{{ $profile->telepon }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">WhatsApp</th>
                                <td>{{ $profile->whatsapp }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Email</th>
                                <td>{{ $profile->email }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Jam Buka</th>
                                <td>{{ $profile->jam_buka }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Google Maps</th>
                                <td>
                                    @if ($profile->maps_url)
                                        <a href="{{ $profile->maps_url }}" target="_blank" rel="noopener" class="text-break">
                                            Buka Google Maps
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold mb-2">Profil Perusahaan Belum Dibuat</h5>
                <p class="text-muted mb-4">
                    Saat ini website publik memakai data bawaan. Buat profil perusahaan agar dapat diubah kapan saja dari admin.
                </p>
                <a href="{{ route('admin.profil.create') }}" class="btn btn-success fw-semibold">
                    + Buat Profil Perusahaan
                </a>
            </div>
        </div>
    @endif
@endsection
