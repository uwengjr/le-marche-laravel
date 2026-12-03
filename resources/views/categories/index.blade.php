@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="micro-label">CRUD Tabel 1 &mdash; Categories</div>
            <h1 class="font-serif h2 mb-0 mt-1">Manajemen Kategori Produk</h1>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-olive">+ Tambah Kategori Baru</a>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial mb-0">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th width="180" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-muted">{{ $category->description ?? '-' }}</td>
                        <td>{{ $category->products_count }} produk</td>
                        <td class="text-end">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-outline-olive me-1">Edit</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-0 btn-sm text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection