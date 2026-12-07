@extends('layouts.frontend')

@section('title', $material->title)

@section('content')
    {{-- Banner judul --}}
    <section class="read-head">
        <div class="read-head-inner">
            <a href="{{ route('materials.index') }}" class="back-link">&larr; Kembali ke daftar materi</a>

            <div class="mat-top">
                <span class="tag">{{ $material->category->name }}</span>
                <span class="tag type">{{ strtoupper($material->file_type) }}</span>
                <span class="tag open"><i></i> Akses Terbuka</span>
            </div>

            <h1>{{ $material->title }}</h1>

            @if ($material->description)
                <p>{{ $material->description }}</p>
            @endif
        </div>
    </section>

    {{-- Pembaca --}}
    <section class="reader-wrap">
        <div class="reader" id="reader" oncontextmenu="return false;">
            <div class="reader-bar">
                <div class="dots"><i></i><i></i><i></i></div>
                <div class="reader-title">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg>
                    Mode baca &middot; LKP PalComTech
                </div>
                <button type="button" class="fs-btn" id="fsBtn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                    <span>Layar Penuh</span>
                </button>
            </div>

            <div class="reader-body">
                @if ($material->file_type === 'pdf')
                    <iframe src="{{ route('materials.file', $material) }}#toolbar=0&navpanes=0&scrollbar=1"
                            title="{{ $material->title }}"></iframe>
                @elseif ($material->file_type === 'mp4')
                    <video controls controlsList="nodownload noplaybackrate" disablePictureInPicture>
                        <source src="{{ route('materials.file', $material) }}" type="video/mp4">
                    </video>
                @else
                    <div class="viewer-fallback">
                        <h3>Format {{ strtoupper($material->file_type) }} tidak bisa dibaca di sini</h3>
                        <p>Hubungi tutor untuk materi ini.</p>
                    </div>
                @endif
                <div class="watermark" aria-hidden="true">LKP PalComTech &middot; Baturaja</div>
            </div>
        </div>

        <div class="read-note">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Materi ini hanya untuk dibaca di sini dan tidak dapat diunduh. Jangan dibagikan ke pihak lain.
        </div>
    </section>
@endsection