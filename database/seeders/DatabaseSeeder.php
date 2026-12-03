<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Le Marché',
            'email' => 'admin@lemarche.id',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data Kategori
        $jaket = Category::create([
            'name' => 'Jaket',
            'description' => 'Koleksi outerwear dan jaket kasual dengan potongan klasik.',
        ]);

        $denim = Category::create([
            'name' => 'Celana Denim',
            'description' => 'Koleksi celana denim berbahan tebal dan tahan lama.',
        ]);

        // 3. Data Produk
        $produk1 = Product::create([
            'category_id' => $jaket->id,
            'name' => 'Presley-51 Field Jacket — Olive',
            'price' => 949000,
            'stock' => 15,
            'description' => 'Jaket lapangan berbahan katun 9 oz berwarna olive dengan potongan klasik.',
        ]);

        Product::create([
            'category_id' => $jaket->id,
            'name' => 'De Niro-65 Field Jacket — Olive',
            'price' => 1099000,
            'stock' => 12,
            'description' => 'Jaket outerwear dengan kerah tinggi dan detail saku fungsional.',
        ]);

        $produk3 = Product::create([
            'category_id' => $denim->id,
            'name' => 'Selvedge Straight Denim — Indigo',
            'price' => 1600000,
            'stock' => 18,
            'description' => 'Celana denim potongan lurus dengan bahan raw denim 14 oz.',
        ]);

        Product::create([
            'category_id' => $jaket->id,
            'name' => 'Type-II Denim Jacket — Vintage Wash',
            'price' => 1350000,
            'stock' => 10,
            'description' => 'Jaket denim klasik dengan aksen lipatan depan dan kancing logam.',
        ]);

        // 4. Data Pelanggan
        $pelanggan1 = Customer::create([
            'name' => 'Rafli Zeirofi Pohan',
            'email' => 'rafli@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Dipatiukur No. 112, Bandung',
        ]);

        $pelanggan2 = Customer::create([
            'name' => 'Daffa Rizky Ramadhan',
            'email' => 'daffa@example.com',
            'phone' => '082198765432',
            'address' => 'Jl. Dago Asri No. 45, Bandung',
        ]);

        // 5. Data Pesanan
        Order::create([
            'order_code' => 'LM-20261204-001',
            'customer_id' => $pelanggan1->id,
            'product_id' => $produk1->id,
            'quantity' => 1,
            'total_price' => 949000,
            'status' => 'completed',
        ]);

        Order::create([
            'order_code' => 'LM-20261204-002',
            'customer_id' => $pelanggan2->id,
            'product_id' => $produk3->id,
            'quantity' => 1,
            'total_price' => 1600000,
            'status' => 'pending',
        ]);
    }
}