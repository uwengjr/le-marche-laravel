<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LE MARCHÉ — Curated Apparel &amp; Essentials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --olive-primary: #566246;
            --olive-dark: #434D36;
            --cream-bg: #F4F1EA;
            --cream-card: #EBE6DC;
            --border-sand: #D8D1C3;
            --text-dark: #23261F;
            --text-muted: #6C7065;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--cream-bg);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .micro-label {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Navbar */
        .navbar-editorial {
            background-color: var(--cream-bg);
            border-bottom: 1px solid var(--border-sand);
            padding: 18px 0;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.2em;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--olive-primary);
            text-decoration: none;
        }

        /* Hero Section */
        .hero-editorial {
            background-color: var(--olive-primary);
            color: #F4F1EA;
            padding: 72px 0;
        }

        /* Cards & Buttons */
        .card-product {
            background-color: #FAF8F5;
            border: 1px solid var(--border-sand);
            border-radius: 0;
            padding: 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.2s ease;
        }

        .card-product:hover {
            border-color: var(--olive-primary);
        }

        .card-form {
            background-color: var(--cream-card);
            border: 1px solid var(--border-sand);
            border-radius: 0;
            padding: 36px;
        }

        .btn-olive {
            background-color: var(--olive-primary);
            color: #FFFFFF;
            border: 1px solid var(--olive-primary);
            border-radius: 0;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 11px 20px;
            font-weight: 600;
        }

        .btn-olive:hover {
            background-color: var(--olive-dark);
            color: #FFFFFF;
        }

        .btn-outline-olive {
            background-color: transparent;
            color: var(--text-dark);
            border: 1px solid var(--text-dark);
            border-radius: 0;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 8px 16px;
            font-weight: 600;
        }

        .btn-outline-olive:hover,
        .btn-outline-olive.active {
            background-color: var(--olive-primary);
            border-color: var(--olive-primary);
            color: #FFFFFF;
        }

        .form-control, .form-select {
            background-color: #FAF8F5;
            border: 1px solid var(--border-sand);
            border-radius: 0;
            padding: 11px 14px;
            font-size: 0.92rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: #FFFFFF;
            border-color: var(--olive-primary);
            box-shadow: none;
        }

        .receipt-box {
            background-color: #DCE3D3;
            border: 1px solid var(--olive-primary);
            color: #23261F;
            padding: 28px;
        }
    </style>
</head>
<body>

    <!-- Navbar Publik -->
    <nav class="navbar-editorial sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('store.index') }}" class="brand-logo">LE MARCHÉ</a>
            <div class="d-flex align-items-center gap-3">
                <a href="#katalog" class="text-decoration-none text-dark small text-uppercase fw-semibold d-none d-md-inline" style="letter-spacing: 0.12em;">Katalog</a>
                <a href="#form-pesan" class="text-decoration-none text-dark small text-uppercase fw-semibold d-none d-md-inline" style="letter-spacing: 0.12em;">Pesan Sekarang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-olive py-2 px-3">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-olive">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Editorial -->
    <header class="hero-editorial">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="text-uppercase small mb-2" style="letter-spacing: 0.18em; opacity: 0.75;">
                        Atelier &amp; Heritage Menswear
                    </div>
                    <h1 class="font-serif display-5 fw-semibold mb-3">
                        Potongan Klasik untuk Keseharian Modern.
                    </h1>
                    <p class="mb-4" style="max-width: 560px; opacity: 0.88; line-height: 1.7;">
                        Pilih koleksi jaket lapangan dan celana denim pilihan kami. Pemesanan langsung diproses oleh tim administrasi tanpa perlu membuat akun.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#katalog" class="btn btn-light rounded-0 text-uppercase px-4 py-2 fw-semibold" style="letter-spacing: 0.14em; font-size: 0.75rem;">
                            Lihat Koleksi
                        </a>
                        <a href="#form-pesan" class="btn btn-outline-light rounded-0 text-uppercase px-4 py-2 fw-semibold" style="letter-spacing: 0.14em; font-size: 0.75rem;">
                            Form Pemesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">

        <!-- Bukti Pemesanan Berhasil -->
        @if (session('order_success'))
            @php $receipt = session('order_success'); @endphp
            <div class="receipt-box mb-5">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <div class="micro-label text-dark mb-1">Konfirmasi Transaksi Berhasil</div>
                        <h2 class="font-serif h4 mb-2">Terima kasih, {{ $receipt['customer_name'] }}! Pesanan Anda telah dicatat.</h2>
                        <p class="mb-0 small">
                            Kode Pesanan: <strong>{{ $receipt['order_code'] }}</strong> &middot;
                            Produk: <strong>{{ $receipt['product_name'] }}</strong> ({{ $receipt['quantity'] }} pcs) &middot;
                            Total Tagihan: <strong>Rp {{ number_format($receipt['total_price'], 0, ',', '.') }}</strong>
                        </p>
                    </div>
                    <span class="badge bg-dark rounded-0 text-uppercase px-3 py-2" style="letter-spacing: 0.12em;">
                        Status: Pending
                    </span>
                </div>
            </div>
        @endif

        <!-- Filter & Katalog Produk -->
        <section id="katalog" class="mb-5 pt-2">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
                <div>
                    <div class="micro-label">Etalase Toko</div>
                    <h2 class="font-serif h2 mb-0 mt-1">Koleksi Tersedia</h2>
                </div>

                <!-- Filter Kategori -->
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('store.index') }}#katalog" class="btn btn-outline-olive {{ !request('category') ? 'active' : '' }}">
                        Semua ({{ \App\Models\Product::count() }})
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('store.index', ['category' => $category->id]) }}#katalog"
                           class="btn btn-outline-olive {{ request('category') == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-lg-3">
                        <div class="card-product h-100">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="micro-label">{{ $product->category->name }}</span>
                                    <span class="small text-muted">Stok: {{ $product->stock }}</span>
                                </div>
                                <h3 class="font-serif h5 mb-2">{{ $product->name }}</h3>
                                <p class="small text-muted mb-4" style="line-height: 1.6;">
                                    {{ $product->description ?? 'Koleksi pilihan dengan material berkualitas tinggi.' }}
                                </p>
                            </div>

                            <div>
                                <div class="fw-semibold mb-3" style="font-size: 1.05rem;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                                @if ($product->stock > 0)
                                    <button type="button" onclick="pilihProduk({{ $product->id }})" class="btn btn-olive w-100">
                                        Pilih &amp; Pesan
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary rounded-0 w-100 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.12em;" disabled>
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center text-muted py-5 border" style="border-color: var(--border-sand) !important;">
                            Belum ada produk pada kategori ini.
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Form Pemesanan Langsung (Guest Checkout) -->
        <section id="form-pesan" class="pt-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card-form">
                        <div class="mb-4">
                            <div class="micro-label">Direct Order &mdash; Tanpa Akun</div>
                            <h2 class="font-serif h3 mb-1 mt-1">Formulir Pemesanan Pelanggan</h2>
                            <p class="small text-muted mb-0">Isi detail produk dan alamat pengiriman Anda. Pesanan akan langsung diteruskan ke sistem admin.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-0">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('store.checkout') }}" method="POST">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="product_id" class="micro-label mb-2">Pilih Produk *</label>
                                    <select name="product_id" id="product_id" class="form-select" required>
                                        <option value="">-- Pilih Produk dari Katalog --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }} {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                {{ $product->name }} &mdash; Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="quantity" class="micro-label mb-2">Jumlah (Pcs) *</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="micro-label mb-2">Nama Lengkap Penerima *</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="micro-label mb-2">Alamat Email *</label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="micro-label mb-2">Nomor Telepon / WhatsApp *</label>
                                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" placeholder="081234567890" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="address" class="micro-label mb-2">Alamat Lengkap Pengiriman *</label>
                                <textarea name="address" id="address" rows="3" class="form-control" placeholder="Nama jalan, nomor rumah, kecamatan, kota..." required>{{ old('address') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-olive w-100 py-3">
                                Kirim Pesanan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="border-top py-4 mt-5" style="border-color: var(--border-sand) !important;">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="font-serif fw-semibold" style="letter-spacing: 0.16em; color: var(--olive-primary);">LE MARCHÉ</span>
            <span class="micro-label">&copy; {{ date('Y') }} LE MARCHÉ &middot; All Rights Reserved</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function pilihProduk(productId) {
            const select = document.getElementById('product_id');
            select.value = productId;
            document.getElementById('form-pesan').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>
<!-- LE MARCH� Editorial Storefront -->
