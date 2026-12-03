@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
    <div class="mb-4">
        <div class="micro-label">CRUD Tabel 3 &mdash; Tambah Data</div>
        <h1 class="font-serif h2 mb-0 mt-1">Tambah Pelanggan Baru</h1>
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
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="micro-label mb-2">Nama Lengkap *</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Rafli Zeirofi Pohan" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="email" class="micro-label mb-2">Alamat Email *</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="pelanggan@example.com" required>
                </div>
                <div class="col-md-6">
                    <label for="phone" class="micro-label mb-2">Nomor Telepon *</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" placeholder="081234567890" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="address" class="micro-label mb-2">Alamat Pengiriman *</label>
                <textarea name="address" id="address" rows="3" class="form-control" placeholder="Alamat lengkap pelanggan..." required>{{ old('address') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-olive">Simpan Pelanggan</button>
                <a href="{{ route('customers.index') }}" class="btn btn-outline-olive py-2 px-3">Batal</a>
            </div>
        </form>
    </div>
@endsection