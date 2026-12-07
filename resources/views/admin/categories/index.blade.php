@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="topbar">
        <div>
            <h3>Kategori</h3>
            <div class="sub">Kelompokkan materi agar mudah dicari</div>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="quick-btn primary m-0">+ Tambah Kategori</a>
    </div>

    <div class="data-list">
        <div class="data-head">
            <span>Nama Kategori</span>
            <span>Slug</span>
            <span>Materi</span>
            <span class="text-end">Aksi</span>
        </div>

        @forelse ($categories as $category)
            <div class="data-row">
                <div class="data-main">
                    <div class="data-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h7v7H4zM13 6h7v7h-7zM4 15h7v5H4zM13 15h7v5h-7z"/></svg>
                    </div>
                    <strong>{{ $category->name }}</strong>
                </div>
                <div class="data-slug">{{ $category->slug }}</div>
                <div>
                    <span class="count-badge">{{ $category->materials_count }} materi</span>
                </div>
                <div class="data-actions">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="act-btn edit">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus kategori ini beserta semua materinya?')">
                        @csrf
                        @method('DELETE')
                        <button class="act-btn delete">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="data-empty">
                Belum ada kategori. Klik <b>+ Tambah Kategori</b> untuk memulai.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
@endsection