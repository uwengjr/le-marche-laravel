# LE MARCHÉ — Sistem Informasi Manajemen Toko & Katalog Online

**LE MARCHÉ** adalah aplikasi web sistem informasi manajemen toko (*e-commerce* & *back-office* administrasi) yang dibangun menggunakan **Laravel 11**, **Bootstrap 5.3**, dan **MySQL**. Mengusung pendekatan desain editorial minimalis bernuansa hijau *olive* dan krem, aplikasi ini mengintegrasikan **halaman etalase katalog publik** untuk pemesanan langsung oleh pelanggan dengan **panel administrasi terproteksi** untuk mengelola seluruh operasional data toko.

---

## Daftar Isi

1. [Gambaran Umum & Alur Sistem](#gambaran-umum--alur-sistem)
2. [Fitur Utama Aplikasi](#fitur-utama-aplikasi)
3. [Arsitektur & Struktur Proyek (MVC)](#arsitektur--struktur-proyek-mvc)
4. [Struktur Database & Relasi Tabel](#struktur-database--relasi-tabel)
5. [Daftar Route & Hak Akses](#daftar-route--hak-akses)
6. [Teknologi & Persyaratan Sistem](#teknologi--persyaratan-sistem)
7. [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
8. [Akun Administrator & Skenario Pengujian](#akun-administrator--skenario-pengujian)
9. [Anggota Kelompok](#anggota-kelompok)

---

## Gambaran Umum & Alur Sistem

Aplikasi **LE MARCHÉ** dirancang dengan dua alur pengguna yang saling terhubung dalam satu basis data:

1. **Sisi Pembeli (Publik — Tanpa Login / *Guest Checkout*):**
   - Pelanggan mengakses halaman utama (`/`), menelusuri katalog produk, menyaring produk berdasarkan kategori, lalu mengisi formulir pemesanan dengan biodata pengiriman.
   - Sistem secara otomatis menyimpan atau memperbarui data pelanggan ke tabel `customers`, membuat kode pesanan unik (`LM-YYYYMMDD-XXXX`), menghitung total harga, mencatat transaksi ke tabel `orders` dengan status awal `pending`, serta mengurangi stok produk secara otomatis.
2. **Sisi Administrator (Privat — Wajib Login / `Middleware Auth`):**
   - Pengelola toko masuk melalui halaman `/login` untuk mengakses **Dashboard** dan mengelola operasi **CRUD** pada 4 tabel utama (`categories`, `products`, `customers`, dan `orders`), termasuk memperbarui status pesanan hingga `completed` yang otomatis terakumulasi ke dalam laporan total pendapatan.

---

## Fitur Utama Aplikasi

### 1. Etalase Katalog & Pemesanan Langsung (Publik)
- Tampilan katalog produk responsif dengan filter berdasarkan kategori.
- Fitur *auto-select* produk ke formulir pemesanan.
- Pemesanan langsung tanpa registrasi akun pembeli (*guest checkout*).
- Validasi ketersediaan stok otomatis sebelum transaksi diproses dan pengurangan stok setelah pesanan berhasil dibuat.
- Tampilan bukti konfirmasi transaksi beserta kode pesanan unik setelah *checkout*.

### 2. Autentikasi, Keamanan & Pembatasan Hak Akses
- **Autentikasi Sesi:** Login dan logout administrator melalui `AuthController` dengan regenerasi sesi keamanan.
- **Proteksi Route (`Middleware Auth`):** Seluruh halaman dashboard dan manajemen data CRUD terkunci dari akses pengguna yang belum login.
- **Validasi Server-Side:** Seluruh input formulir divalidasi secara ketat menggunakan `$request->validate()`.
- **Proteksi CSRF:** Seluruh formulir pengiriman data (`POST`, `PUT`, `DELETE`) dilengkapi token `@csrf`.

### 3. Dashboard Pengelolaan Toko
- Ringkasan total pendapatan bersih yang dihitung otomatis dari seluruh pesanan berstatus `completed`.
- Kartu statistik jumlah data pada 4 tabel utama (Kategori, Produk, Pelanggan, dan Pesanan).
- Tabel pemantauan 5 transaksi pesanan terbaru secara *real-time*.

### 4. Manajemen CRUD 4 Tabel Utama Berelasi
- **Manajemen Kategori (`categories`):** Tambah, lihat, ubah, dan hapus kategori produk beserta jumlah produk di dalamnya.
- **Manajemen Produk (`products`):** Tambah, lihat, ubah, dan hapus data produk, harga satuan, jumlah stok, deskripsi, serta pemilihan kategori.
- **Manajemen Pelanggan (`customers`):** Tambah, lihat, ubah, dan hapus biodata pelanggan (nama, email unik, nomor telepon, alamat) beserta riwayat jumlah transaksi.
- **Manajemen Pesanan (`orders`):** Tambah, lihat, ubah, dan hapus data transaksi pesanan, penghitungan `total_price` otomatis (`harga x jumlah`), serta pengelolaan status pesanan (`pending`, `paid`, `shipped`, `completed`, `cancelled`).

---

## Arsitektur & Struktur Proyek (MVC)

```text
le-marche/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php        # Proses login & logout administrator
│   │       ├── StoreController.php       # Katalog publik & pemesanan pelanggan (guest checkout)
│   │       ├── DashboardController.php   # Statistik ringkasan & 5 pesanan terbaru
│   │       ├── CategoryController.php    # CRUD tabel categories
│   │       ├── ProductController.php     # CRUD tabel products
│   │       ├── CustomerController.php    # CRUD tabel customers
│   │       └── OrderController.php       # CRUD tabel orders
│   └── Models/
│       ├── User.php                      # Model akun administrator
│       ├── Category.php                  # Model & relasi hasMany ke Product
│       ├── Product.php                   # Model & relasi belongsTo Category, hasMany Order
│       ├── Customer.php                  # Model & relasi hasMany Order
│       └── Order.php                     # Model & relasi belongsTo Customer & Product
├── database/
│   ├── migrations/                       # Skema pembuatan tabel MySQL
│   └── seeders/
│       └── DatabaseSeeder.php            # Data awal admin, kategori, produk, pelanggan & pesanan
├── resources/
│   └── views/
│       ├── layouts/app.blade.php         # Template utama dashboard (Sidebar Olive & Cream)
│       ├── store/index.blade.php         # Halaman etalase katalog & form pesan pembeli
│       ├── auth/login.blade.php          # Halaman login administrator
│       ├── dashboard.blade.php           # Halaman utama dashboard admin
│       ├── categories/                   # View index, create, edit kategori
│       ├── products/                     # View index, create, edit produk
│       ├── customers/                    # View index, create, edit pelanggan
│       └── orders/                       # View index, create, edit pesanan
└── routes/
    └── web.php                           # Definisi seluruh rute publik & rute terproteksi auth
```

---

## Struktur Database & Relasi Tabel

Database MySQL (`le_marche`) terdiri dari tabel autentikasi `users` serta **4 tabel utama** yang saling berelasi menggunakan Eloquent ORM:

| Nama Tabel | Kolom Utama | Relasi Eloquent |
| :--- | :--- | :--- |
| **`users`** | `id`, `name`, `email`, `password` | Tabel autentikasi khusus administrator. |
| **`categories`** | `id`, `name`, `description` | `hasMany(Product::class)` — Satu kategori memiliki banyak produk. |
| **`products`** | `id`, `category_id` (FK), `name`, `price`, `stock`, `description` | `belongsTo(Category::class)` & `hasMany(Order::class)`. |
| **`customers`** | `id`, `name`, `email` (Unique), `phone`, `address` | `hasMany(Order::class)` — Satu pelanggan dapat memiliki banyak pesanan. |
| **`orders`** | `id`, `order_code` (Unique), `customer_id` (FK), `product_id` (FK), `quantity`, `total_price`, `status` | `belongsTo(Customer::class)` & `belongsTo(Product::class)`. |

---

## Daftar Route & Hak Akses

| Method | URI | Controller & Method | Hak Akses | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `StoreController@index` | Publik | Halaman katalog & form pemesanan pembeli |
| `POST` | `/checkout` | `StoreController@checkout` | Publik | Memproses pemesanan pelanggan ke database |
| `GET` | `/login` | `AuthController@showLogin` | Publik | Menampilkan formulir login admin |
| `POST` | `/login` | `AuthController@login` | Publik | Memverifikasi kredensial administrator |
| `POST` | `/logout` | `AuthController@logout` | `auth` | Mengakhiri sesi login administrator |
| `GET` | `/dashboard` | `DashboardController@index` | `auth` | Menampilkan ringkasan pendapatan & statistik toko |
| `Resource` | `/categories` | `CategoryController` | `auth` | Manajemen CRUD tabel `categories` |
| `Resource` | `/products` | `ProductController` | `auth` | Manajemen CRUD tabel `products` |
| `Resource` | `/customers` | `CustomerController` | `auth` | Manajemen CRUD tabel `customers` |
| `Resource` | `/orders` | `OrderController` | `auth` | Manajemen CRUD tabel `orders` |

---

## Teknologi & Persyaratan Sistem

- **PHP:** Versi 8.2 atau lebih baru
- **Framework Backend:** Laravel 11
- **Frontend & Styling:** Blade Template Engine, Bootstrap 5.3 (CDN), Google Fonts (*Playfair Display* & *Plus Jakarta Sans*)
- **Database:** MySQL / MariaDB
- **Dependency Manager:** Composer

---

## Panduan Instalasi Lokal

1. **Clone repository ini ke komputer lokal:**
   ```bash
   git clone [https://github.com/USERNAME_KAMU/le-marche-laravel.git](https://github.com/uwengjr/le-marche-laravel.git)
   cd le-marche-laravel
   ```

2. **Install seluruh dependensi PHP melalui Composer:**
   ```bash
   composer install
   ```

3. **Buat salinan file konfigurasi `.env` dan generate kunci aplikasi:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Buat database MySQL baru bernama `le_marche`, lalu sesuaikan konfigurasi pada file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=le_marche
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi tabel dan pengisian data awal (*seeder*):**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## Akun Administrator & Skenario Pengujian

### Kredensial Login Admin
- **URL Login:** `http://127.0.0.1:8000/login`
- **Email:** `admin@lemarche.id`
- **Password:** `password123`

### Alur Pengujian Aplikasi
1. Buka `http://127.0.0.1:8000` sebagai **Pembeli**, pilih produk pada katalog, isi biodata pengiriman pada formulir pemesanan, lalu klik **Kirim Pesanan Sekarang**.
2. Catat kode pesanan unik yang muncul pada kotak konfirmasi transaksi.
3. Klik tombol **Login Admin** di pojok kanan atas dan masuk menggunakan akun administrator di atas.
4. Periksa menu **Dashboard**, **Pelanggan**, dan **Pesanan** untuk memastikan data transaksi baru telah masuk dan stok produk berkurang.
5. Ubah status pesanan menjadi **Completed** melalui menu **Pesanan > Edit**, lalu kembali ke **Dashboard** untuk melihat pembaruan total pendapatan.

---

## Anggota Kelompok

1. **Rafli Zeirofi Pohan** — `[10124025]` (Peran: Backend, Database & Autentikasi)
2. **Daffa Rizky Ramadhan** — `[10124475]` (Peran: Frontend Blade, UI/UX & CRUD Views)