@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mb-4">
        <div class="micro-label">CRUD Tabel 1 &mdash; Ubah Data</div>
        <h1 class="font-serif h2 mb-0 mt-1">Edit Kategori</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-editorial" style="max-width: 680px;">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="micro-label mb-2">Nama Kategori *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>

            <div class="mb-4">
                <label for="description" class="micro-label mb-2">Deskripsi Kategori</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-olive">Perbarui Kategori</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-olive py-2 px-3">Batal</a>
            </div>
        </form>
    </div>
@endsection