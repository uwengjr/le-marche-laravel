@extends('layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="micro-label">CRUD Tabel 4 &mdash; Orders</div>
            <h1 class="font-serif h2 mb-0 mt-1">Manajemen Transaksi Pesanan</h1>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-olive">+ Tambah Pesanan Baru</a>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th width="180" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $index => $order)
                    @php
                        $badgeClass = match($order->status) {
                            'completed' => 'bg-success',
                            'paid', 'shipped' => 'bg-primary',
                            'cancelled' => 'bg-danger',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->product->name }}</td>
                        <td>{{ $order->quantity }} pcs</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-0 text-uppercase {{ $badgeClass }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-outline-olive me-1">Edit</a>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-0 btn-sm text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection