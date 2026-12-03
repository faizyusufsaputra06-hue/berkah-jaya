@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')
@section('page-title', 'Kelola Artikel & Berita')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form action="{{ route('admin.artikel.index') }}" method="GET" class="d-flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="form-control form-control-sm"
                    placeholder="Cari judul artikel..."
                >
                <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.artikel.create') }}" class="btn btn-success btn-sm fw-semibold">
                + Tambah Artikel
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 72px;">Gambar</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>
                                @if ($article->gambar_url)
                                    <img
                                        src="{{ $article->gambar_url }}"
                                        alt="{{ $article->judul }}"
                                        class="rounded border"
                                        style="width: 56px; height: 42px; object-fit: cover;"
                                    >
                                @else
                                    <span class="badge text-bg-light border text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $article->judul }}</div>
                                @if ($article->ringkasan)
                                    <div class="text-muted small text-truncate" style="max-width: 340px;">
                                        {{ $article->ringkasan }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $article->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $article->status === 'published' ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="small text-muted">
                                {{ $article->published_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.artikel.edit', $article) }}" class="btn btn-outline-primary btn-sm">
                                    Edit
                                </a>
                                <form
                                    action="{{ route('admin.artikel.destroy', $article) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus artikel ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada artikel{{ $q !== '' ? ' untuk kata kunci "' . $q . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="card-footer bg-white">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
