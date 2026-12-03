@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@section('content')
    <div class="mb-4">
        <div class="micro-label">CRUD Tabel 4 &mdash; Tambah Data</div>
        <h1 class="font-serif h2 mb-0 mt-1">Tambah Pesanan Baru</h1>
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
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="customer_id" class="micro-label mb-2">Pilih Pelanggan *</label>
                <select name="customer_id" id="customer_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="product_id" class="micro-label mb-2">Pilih Produk *</label>
                <select name="product_id" id="product_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} &mdash; Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="quantity" class="micro-label mb-2">Jumlah (Pcs) *</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
                </div>
                <div class="col-md-6">
                    <label for="status" class="micro-label mb-2">Status Pesanan *</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="shipped" {{ old('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-olive">Simpan Pesanan</button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-olive py-2 px-3">Batal</a>
            </div>
        </form>
    </div>
@endsection