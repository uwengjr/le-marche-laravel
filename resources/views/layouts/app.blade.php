<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — LE MARCHÉ</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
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

        body {
            background-color: var(--cream-bg);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: var(--olive-primary);
            color: #F4F1EA;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 20px;
            z-index: 100;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.18em;
            font-size: 1.25rem;
            font-weight: 600;
            color: #FFFFFF;
            text-decoration: none;
        }

        .brand-subtitle {
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(244, 241, 234, 0.7);
            margin-top: 4px;
        }

        .menu-label {
            font-size: 0.68rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(244, 241, 234, 0.6);
            margin: 28px 0 10px 12px;
        }

        .nav-link-custom {
            display: block;
            padding: 11px 14px;
            color: rgba(244, 241, 234, 0.85);
            text-decoration: none;
            font-size: 0.82rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background-color: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
        }

        /* Main Content Area */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: var(--cream-bg);
            border-bottom: 1px solid var(--border-sand);
            padding: 16px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .content-area {
            padding: 32px 36px;
        }

        /* Editorial Cards & Buttons */
        .card-editorial {
            background-color: var(--cream-card);
            border: 1px solid var(--border-sand);
            border-radius: 0;
            padding: 24px;
        }

        .card-olive {
            background-color: var(--olive-primary);
            color: #FFFFFF;
            border: none;
            border-radius: 0;
            padding: 28px;
        }

        .btn-olive {
            background-color: var(--olive-primary);
            color: #FFFFFF;
            border: 1px solid var(--olive-primary);
            border-radius: 0;
            font-size: 0.75rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 10px 18px;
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
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 12px;
            font-weight: 600;
        }

        .btn-outline-olive:hover {
            background-color: var(--olive-primary);
            border-color: var(--olive-primary);
            color: #FFFFFF;
        }

        .form-control, .form-select {
            background-color: #FAF8F5;
            border: 1px solid var(--border-sand);
            border-radius: 0;
            padding: 10px 14px;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: #FFFFFF;
            border-color: var(--olive-primary);
            box-shadow: none;
        }

        .table-editorial {
            background-color: #FAF8F5;
            border: 1px solid var(--border-sand);
        }

        .table-editorial thead th {
            background-color: var(--cream-card);
            color: var(--text-muted);
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-sand);
            padding: 14px 16px;
        }

        .table-editorial tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-sand);
            font-size: 0.9rem;
        }

        .micro-label {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigasi -->
    <aside class="sidebar">
        <div>
            <div class="px-2">
                <a href="{{ route('dashboard') }}" class="brand-title">LE MARCHÉ</a>
                <div class="brand-subtitle">Admin Management</div>
            </div>

            <div class="menu-label">Menu Utama</div>
            <nav>
                <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="nav-link-custom {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('products.index') }}" class="nav-link-custom {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Produk
                </a>
                <a href="{{ route('customers.index') }}" class="nav-link-custom {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    Pelanggan
                </a>
                <a href="{{ route('orders.index') }}" class="nav-link-custom {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    Pesanan
                </a>
            </nav>
        </div>

        <div class="px-2 pt-3 border-top border-light border-opacity-25">
            <div class="small fw-semibold text-white">{{ Auth::user()->name }}</div>
            <div class="small text-white-50 mb-3" style="font-size: 0.78rem;">{{ Auth::user()->email }}</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-0 text-uppercase" style="letter-spacing: 0.12em; font-size: 0.72rem;">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="main-wrapper">
        <header class="topbar">
            <span>LE MARCHÉ &middot; CONTROL PANEL</span>
            <span>{{ date('d M Y') }}</span>
        </header>

        <main class="content-area">
            @if (session('success'))
                <div class="alert alert-success rounded-0 border-0 mb-4" style="background-color: #DCE3D3; color: #2D3821;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!-- LE MARCH� Admin Layout -->
