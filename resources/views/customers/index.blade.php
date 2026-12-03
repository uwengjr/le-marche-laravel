@extends('layouts.app')

@section('title', 'Manajemen Pelanggan')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="micro-label">CRUD Tabel 3 &mdash; Customers</div>
            <h1 class="font-serif h2 mb-0 mt-1">Manajemen Data Pelanggan</h1>
        </div>
        <a href="{{ route('customers.create') }}" class="btn btn-olive">+ Tambah Pelanggan Baru</a>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial mb-0">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Pesanan</th>
                    <th width="180" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $index => $customer)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="text-muted">{{ Str::limit($customer->address, 45) }}</td>
                        <td>{{ $customer->orders_count }} transaksi</td>
                        <td class="text-end">
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-outline-olive me-1">Edit</a>
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-0 btn-sm text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection