@extends('layouts.admin')

@section('title', 'Tambah Materi')

@section('content')
    <h3 class="mb-4">Tambah Materi</h3>

    <form action="{{ route('admin.materials.store') }}" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Pilih kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">File (pdf atau mp4; maks 50 MB)</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Cover (opsional)</label>
            <input type="file" name="cover" class="form-control" accept="image/*">
            <div class="form-text">JPG, PNG, atau WEBP, maks 2 MB. Rasio 16:9 paling pas.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Password Materi</label>
            <input type="text" name="password" class="form-control" required minlength="4">
            <div class="form-text">Password ini dibagikan ke peserta untuk membuka materi.</div>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection