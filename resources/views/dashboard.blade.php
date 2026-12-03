@extends('layouts.app')

@section('title', 'Dashboard Pengelolaan Toko')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="micro-label">Overview & Analytics</div>
            <h1 class="font-serif h2 mb-0 mt-1">Dashboard Pengelolaan Toko</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.create') }}" class="btn btn-olive">+ Tambah Produk</a>
            <a href="{{ route('orders.create') }}" class="btn btn-outline-olive py-2 px-3">+ Tambah Pesanan</a>
        </div>
    </div>

    <!-- Kartu Pendapatan Utama -->
    <div class="card-olive mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="text-uppercase small" style="letter-spacing: 0.14em; opacity: 0.8;">Total Pendapatan Selesai</div>
                <div class="font-serif display-6 fw-semibold my-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="small" style="opacity: 0.85;">Akumulasi dari pesanan dengan status <strong>Completed</strong>.</div>
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-light rounded-0 text-uppercase px-4 py-2" style="letter-spacing: 0.12em; font-size: 0.75rem;">
                Lihat Pesanan &rarr;
            </a>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Tabel -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-editorial h-100">
                <div class="font-serif h2 mb-1">{{ $totalCategories }}</div>
                <div class="micro-label mb-3">Total Kategori</div>
                <a href="{{ route('categories.index') }}" class="text-decoration-none text-dark small fw-semibold" style="letter-spacing: 0.08em;">KELOLA KATEGORI &rarr;</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-editorial h-100">
                <div class="font-serif h2 mb-1">{{ $totalProducts }}</div>
                <div class="micro-label mb-3">Total Produk</div>
                <a href="{{ route('products.index') }}" class="text-decoration-none text-dark small fw-semibold" style="letter-spacing: 0.08em;">KELOLA PRODUK &rarr;</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-editorial h-100">
                <div class="font-serif h2 mb-1">{{ $totalCustomers }}</div>
                <div class="micro-label mb-3">Total Pelanggan</div>
                <a href="{{ route('customers.index') }}" class="text-decoration-none text-dark small fw-semibold" style="letter-spacing: 0.08em;">KELOLA PELANGGAN &rarr;</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-editorial h-100">
                <div class="font-serif h2 mb-1">{{ $totalOrders }}</div>
                <div class="micro-label mb-3">Total Pesanan</div>
                <a href="{{ route('orders.index') }}" class="text-decoration-none text-dark small fw-semibold" style="letter-spacing: 0.08em;">KELOLA PESANAN &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Tabel 5 Pesanan Terbaru -->
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <div>
            <div class="micro-label">Aktivitas Terbaru</div>
            <h2 class="font-serif h4 mb-0">5 Pesanan Terakhir</h2>
        </div>
        <a href="{{ route('orders.index') }}" class="text-decoration-none text-dark small fw-semibold">SEMUA PESANAN &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="table table-editorial mb-0">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->product->name }}</td>
                        <td>{{ $order->quantity }} pcs</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-0 text-uppercase {{ $order->status === 'completed' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection