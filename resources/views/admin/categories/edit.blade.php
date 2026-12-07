@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <h3 class="mb-4">Edit Kategori</h3>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required autofocus>
        </div>
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection