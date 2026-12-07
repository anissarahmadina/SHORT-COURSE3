@extends('layouts.admin')

@section('title', 'Preview Materi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">{{ $material->title }}</h3>
            <small class="text-muted">{{ $material->category->name }} &middot; {{ strtoupper($material->file_type) }}</small>
        </div>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($material->description)
        <p>{{ $material->description }}</p>
    @endif

    @if ($material->file_type === 'pdf')
        <iframe src="{{ route('admin.materials.file', $material) }}" style="width:100%; height:75vh;" class="border rounded"></iframe>
    @elseif ($material->file_type === 'mp4')
        <video controls style="width:100%; max-height:75vh;">
            <source src="{{ route('admin.materials.file', $material) }}" type="video/mp4">
        </video>
    @else
        <div class="alert alert-info">
            Format {{ strtoupper($material->file_type) }} tidak bisa ditampilkan langsung di browser.
        </div>
        <a href="{{ route('admin.materials.file', $material) }}" class="btn btn-primary">Download File</a>
    @endif
@endsection