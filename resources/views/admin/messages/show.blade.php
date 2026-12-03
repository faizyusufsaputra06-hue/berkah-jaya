@extends('admin.layouts.app')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan Masuk')

@section('content')
    <div class="card border-0 shadow-sm" style="max-width: 760px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0">{{ $message->subjek }}</h5>
                <small class="text-muted">Diterima pada {{ $message->created_at?->format('d F Y, H:i') }}</small>
            </div>
            <a href="{{ route('admin.pesan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="card-body p-4">
            <div class="row g-2 mb-4 pb-3 border-bottom small">
                <div class="col-sm-4">
                    <div class="text-muted">Nama Pengirim</div>
                    <div class="fw-semibold">{{ $message->nama }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Email</div>
                    <div><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Telepon</div>
                    <div class="fw-semibold">{{ $message->telepon }}</div>
                </div>
            </div>

            <div class="mb-4">
                <div class="text-muted small mb-1">Isi Pesan</div>
                <div class="p-3 rounded bg-light border" style="white-space: pre-line;">{{ $message->pesan }}</div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-between">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subjek) }}" class="btn btn-success btn-sm">
                    Balas via Email
                </a>

                <form
                    action="{{ route('admin.pesan.destroy', $message) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus pesan ini?')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Pesan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
