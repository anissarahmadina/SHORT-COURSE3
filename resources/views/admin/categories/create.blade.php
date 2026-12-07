@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <h3 class="mb-4">Tambah Kategori</h3>

    <form action="{{ route('admin.categories.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection