@extends('layouts.admin')

@section('title', 'Edit Materi')

@section('content')
    <h3 class="mb-4">Edit Materi</h3>

    <form action="{{ route('admin.materials.update', $material) }}" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $material->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" value="{{ old('title', $material->title) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $material->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Ganti File (opsional)</label>
            <input type="file" name="file" class="form-control">
            <div class="form-text">File saat ini: {{ strtoupper($material->file_type) }}. Kosongkan jika tidak diganti.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Cover (opsional)</label>
            <input type="file" name="cover" class="form-control" accept="image/*">
            <div class="form-text">JPG, PNG, atau WEBP, maks 2 MB. Kosongkan jika tidak diganti.</div>
            @if ($material->cover_url)
                <img src="{{ $material->cover_url }}" alt="Cover" style="height:80px;border-radius:10px;margin-top:8px;">
            @endif
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru (opsional)</label>
            <input type="text" name="password" class="form-control" minlength="4">
            <div class="form-text">Kosongkan jika password tidak diubah.</div>
        </div>
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection