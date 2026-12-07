@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="topbar">
        <div>
            <h3>Dashboard</h3>
            <div class="sub">Ringkasan PalcomTech Learning</div>
        </div>
        <div class="user-chip">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            {{ auth()->user()->name }}
        </div>
    </div>

    <div class="hero">
        <h2>Halo, <em>{{ auth()->user()->name }}</em>!</h2>
        <p>Kelola materi belajar, atur kategori, dan amankan akses peserta dengan password dari satu tempat.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h10l4 4v12H5zM14 4v5h5M8 13h8M8 17h6"/></svg>
                </div>
                <div>
                    <div class="label">Total Materi</div>
                    <div class="value">{{ $totalMaterials }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h7v7H4zM13 6h7v7h-7zM4 15h7v5H4zM13 15h7v5h-7z"/></svg>
                </div>
                <div>
                    <div class="label">Total Kategori</div>
                    <div class="value">{{ $totalCategories }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="quick">
        <h5>Aksi Cepat</h5>
        <a href="{{ route('admin.materials.create') }}" class="quick-btn primary">+ Tambah Materi</a>
        <a href="{{ route('admin.categories.create') }}" class="quick-btn light">+ Tambah Kategori</a>
    </div>
@endsection