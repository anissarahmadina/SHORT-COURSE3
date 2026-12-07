@extends('layouts.admin')

@section('title', 'Materi')

@section('content')
    <div class="topbar">
        <div>
            <h3>Materi</h3>
            <div class="sub">Kelola file materi dan password aksesnya</div>
        </div>
        <a href="{{ route('admin.materials.create') }}" class="quick-btn primary m-0">+ Tambah Materi</a>
    </div>

    <div class="data-list material-list">
        <div class="data-head">
            <span>Judul Materi</span>
            <span>Kategori</span>
            <span>Tipe</span>
            <span>Dibuat</span>
            <span class="text-end">Aksi</span>
        </div>

        @forelse ($materials as $material)
            <div class="data-row">
                <div class="data-main">
                    <div class="data-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h10l4 4v12H5zM14 4v5h5M8 13h8M8 17h6"/></svg>
                    </div>
                    <strong>{{ $material->title }}</strong>
                </div>
                <div>
                    <span class="count-badge">{{ $material->category->name }}</span>
                </div>
                <div>
                    <span class="type-badge">{{ strtoupper($material->file_type) }}</span>
                </div>
                <div class="data-slug">{{ $material->created_at->format('d M Y') }}</div>
                <div class="data-actions">
                    <a href="{{ route('admin.materials.preview', $material) }}" class="act-btn preview">Preview</a>
                    <a href="{{ route('admin.materials.edit', $material) }}" class="act-btn edit">Edit</a>
                    <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="act-btn delete">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="data-empty">
                Belum ada materi. Klik <b>+ Tambah Materi</b> untuk memulai.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $materials->links('pagination::bootstrap-5') }}
    </div>
@endsection