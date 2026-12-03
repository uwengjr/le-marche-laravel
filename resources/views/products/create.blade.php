@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <div class="mb-4">
        <div class="micro-label">CRUD Tabel 2 &mdash; Tambah Data</div>
        <h1 class="font-serif h2 mb-0 mt-1">Tambah Produk Baru</h1>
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

    <div class="card-editorial" style="max-width: 720px;">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="category_id" class="micro-label mb-2">Kategori Produk *</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="micro-label mb-2">Nama Produk *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Presley-51 Field Jacket — Olive" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="price" class="micro-label mb-2">Harga (Rp) *</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" min="0" placeholder="949000" required>
                </div>
                <div class="col-md-6">
                    <label for="stock" class="micro-label mb-2">Stok (Pcs) *</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock') }}" min="0" placeholder="15" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="micro-label mb-2">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Deskripsi bahan dan model produk...">{{ old('description') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-olive">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-olive py-2 px-3">Batal</a>
            </div>
        </form>
    </div>
@endsection