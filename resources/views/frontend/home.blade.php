@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')
    {{-- ===== Hero ===== --}}
    <div class="hero-wrap">
        <section class="hero-f">
            <div class="hero-text reveal">
                <span class="pill"><i class="dot"></i> Generasi AI &middot; Baturaja</span>
                <h1>Skill Naik<br><em>Untuk Masa Depan</em><br>Lebih Baik</h1>
                <p>Akses materi belajar PalcomTech dengan mudah. Pilih materi, masukkan password dari tutor, lalu mulai belajar.</p>

                <div class="hero-actions">
                    <a href="{{ route('materials.index') }}" class="btn-f primary">Lihat Materi</a>
                    <a href="#kategori" class="btn-f ghost">Jelajahi Kategori</a>
                </div>

                <div class="hero-stats">
                    <div><strong>{{ $totalMaterials }}</strong><span>Materi</span></div>
                    <div><strong>{{ $totalCategories }}</strong><span>Kategori</span></div>
                    <div><strong>100%</strong><span>Terproteksi</span></div>
                </div>
            </div>

            <div class="hero-art reveal" id="heroArt">
                <div class="ai3d" id="ai3d"></div>
                <div class="float-chip c1">Machine Learning</div>
                <div class="float-chip c2">Coding &amp; Web</div>
                <div class="float-chip c3">Data Analytics</div>
                <div class="loc-badge">Baturaja &middot; Generasi AI</div>
            </div>
        </section>
    </div>

    {{-- ===== Fitur ===== --}}
    <section class="features">
        <div class="feature tilt reveal">
            <span class="f-num">01</span>
            <div class="f-icon3d blue"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg></div>
            <h4>Materi Terproteksi</h4>
            <p>Setiap materi dilindungi password dari tutor dan hanya bisa dibaca, bukan diunduh.</p>
        </div>
        <div class="feature tilt reveal">
            <span class="f-num">02</span>
            <div class="f-icon3d orange"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h7v7H4zM13 6h7v7h-7zM4 15h7v5H4zM13 15h7v5h-7z"/></svg></div>
            <h4>Kategori Rapi</h4>
            <p>Materi dikelompokkan per topik agar mudah dicari dan dipelajari berurutan.</p>
        </div>
        <div class="feature tilt reveal">
            <span class="f-num">03</span>
            <div class="f-icon3d green"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h10l4 4v12H5zM14 4v5h5M8 13h8M8 17h6"/></svg></div>
            <h4>Baca Langsung</h4>
            <p>Buka materi PDF dan video langsung di browser, tanpa perlu instal aplikasi.</p>
        </div>
    </section>

    {{-- ===== Kategori ===== --}}
    <section class="section" id="kategori">
        <div class="section-head reveal">
            <span class="eyebrow">Jelajahi</span>
            <h2>Kategori Materi</h2>
            <p>Pilih topik yang ingin kamu pelajari.</p>
        </div>

        <div class="cat-grid">
            @forelse ($categories as $category)
                <a href="{{ route('materials.index', ['kategori' => $category->slug]) }}" class="cat-card tilt reveal c{{ ($loop->index % 4) + 1 }}">
                    <span class="cat-bg"></span>
                    <div class="cat-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h7v7H4zM13 6h7v7h-7zM4 15h7v5H4zM13 15h7v5h-7z"/></svg>
                    </div>
                    <h4>{{ $category->name }}</h4>
                    <div class="cat-foot">
                        <span>{{ $category->materials_count }} materi</span>
                        <i>&rarr;</i>
                    </div>
                </a>
            @empty
                <p class="empty">Belum ada kategori.</p>
            @endforelse
        </div>
    </section>

    {{-- ===== Materi terbaru ===== --}}
    <section class="section">
        <div class="section-head reveal">
            <span class="eyebrow">Terbaru</span>
            <h2>Materi Terbaru</h2>
            <p>Materi yang baru ditambahkan.</p>
        </div>

        <div class="mat-grid">
            @forelse ($latestMaterials as $material)
                <div class="mat-card tilt reveal">
                    <div class="mat-thumb">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h10l4 4v12H5zM14 4v5h5M8 13h8M8 17h6"/></svg>
                        <b>{{ strtoupper($material->file_type) }}</b>
                    </div>
                    <div class="mat-top">
                        <span class="tag">{{ $material->category->name }}</span>
                        <span class="tag type">{{ strtoupper($material->file_type) }}</span>
                    </div>
                    <h4>{{ $material->title }}</h4>
                    <p>{{ \Illuminate\Support\Str::limit($material->description, 80) ?: 'Tanpa deskripsi.' }}</p>
                    <a href="{{ route('materials.password', $material) }}" class="mat-link">Buka materi &rarr;</a>
                </div>
            @empty
                <p class="empty">Belum ada materi.</p>
            @endforelse
        </div>
    </section>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
@endsection