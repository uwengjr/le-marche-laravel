@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="micro-label">CRUD Tabel 2 &mdash; Products</div>
            <h1 class="font-serif h2 mb-0 mt-1">Manajemen Koleksi Produk</h1>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-olive">+ Tambah Produk Baru</a>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial mb-0">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="180" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-muted">{{ Str::limit($product->description, 60) }}</div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }} pcs</td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-olive me-1">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-0 btn-sm text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection