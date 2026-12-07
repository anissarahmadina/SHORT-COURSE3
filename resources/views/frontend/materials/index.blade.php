@extends('layouts.frontend')

@section('title', 'Materi')

@section('content')
    <section class="page-head">
        <div class="page-head-inner">
            <h1>Materi Belajar</h1>
            <p>Pilih materi, lalu masukkan password dari tutor untuk membukanya.</p>

            <form method="GET" action="{{ route('materials.index') }}" class="search-box">
                @if ($active)
                    <input type="hidden" name="kategori" value="{{ $active }}">
                @endif
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul materi...">
                <button>Cari</button>
            </form>
        </div>
    </section>

    <section class="section" style="padding-top: 36px;">
        <div class="filter-row">
            <a href="{{ route('materials.index') }}" class="filter {{ !$active ? 'on' : '' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('materials.index', ['kategori' => $category->slug]) }}"
                   class="filter {{ $active === $category->slug ? 'on' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="mat-grid">
            @forelse ($materials as $material)
                <div class="mat-card">
                    <div class="mat-top">
                        <span class="tag">{{ $material->category->name }}</span>
                        <span class="tag type">{{ strtoupper($material->file_type) }}</span>
                    </div>
                    <h4>{{ $material->title }}</h4>
                    <p>{{ \Illuminate\Support\Str::limit($material->description, 90) ?: 'Tanpa deskripsi.' }}</p>
                    <a href="{{ route('materials.password', $material) }}" class="mat-open">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg>
                        Buka Materi
                    </a>
                </div>
            @empty
                <p class="empty">Belum ada materi yang cocok.</p>
            @endforelse
        </div>

        <div class="pager">
            {{ $materials->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection