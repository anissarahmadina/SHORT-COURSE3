@extends('layouts.frontend')

@section('title', 'Masukkan Password')

@section('content')
    <section class="gate">
        <div class="gate-card">
            <div class="gate-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg>
            </div>

            <h2>Materi Terkunci</h2>
            <p class="gate-title">{{ $material->title }}</p>
            <div class="mat-top" style="justify-content:center;">
                <span class="tag">{{ $material->category->name }}</span>
                <span class="tag type">{{ strtoupper($material->file_type) }}</span>
            </div>
            <p class="gate-desc">Masukkan password yang diberikan tutor untuk membuka materi ini.</p>

            @if ($errors->any())
                <div class="gate-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('materials.verify', $material) }}">
                @csrf
                <input type="password" name="password" class="gate-input" placeholder="Masukkan password" required autofocus>
                <button class="btn-f primary" style="width:100%;">Buka Materi</button>
            </form>

            <a href="{{ route('materials.index') }}" class="gate-back">&larr; Kembali ke daftar materi</a>
        </div>
    </section>
@endsection