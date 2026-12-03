@extends('admin.layouts.app')

@section('title', 'Akun Admin')
@section('page-title', 'Pengaturan Akun Admin')

@section('content')
    <div class="row g-4">
        {{-- Ubah Nama & Email --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Informasi Akun</h5>
                    <small class="text-muted">Ubah nama tampilan dan alamat email untuk login admin.</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.akun.profile') }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Admin <span class="text-danger">*</span>
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $admin->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                Email Login <span class="text-danger">*</span>
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', $admin->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success fw-semibold">
                            Simpan Nama &amp; Email
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ubah Password --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Ubah Password</h5>
                    <small class="text-muted">Masukkan password lama untuk mengganti dengan password baru (minimal 8 karakter).</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.akun.password') }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">
                                Password Saat Ini <span class="text-danger">*</span>
                            </label>
                            <input
                                id="current_password"
                                type="password"
                                name="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                required
                            >
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password Baru <span class="text-danger">*</span>
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                minlength="8"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">
                                Konfirmasi Password Baru <span class="text-danger">*</span>
                            </label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-warning fw-semibold">
                            Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
