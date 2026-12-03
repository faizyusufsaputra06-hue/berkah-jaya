@extends('admin.layouts.app')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr class="{{ $message->dibaca ? '' : 'table-warning' }}">
                            <td>
                                <div class="fw-semibold">{{ $message->nama }}</div>
                                <div class="small text-muted">{{ $message->email }} &bull; {{ $message->telepon }}</div>
                            </td>
                            <td>{{ $message->subjek }}</td>
                            <td>
                                @if ($message->dibaca)
                                    <span class="badge text-bg-secondary">Sudah Dibaca</span>
                                @else
                                    <span class="badge text-bg-danger">Baru</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $message->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pesan.show', $message) }}" class="btn btn-outline-success btn-sm">
                                    Baca
                                </a>
                                <form
                                    action="{{ route('admin.pesan.destroy', $message) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus pesan dari {{ addslashes($message->nama) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="card-footer bg-white">
                {{ $messages->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
