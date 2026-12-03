<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->when($request->category, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->get();

        return view('store.index', compact('categories', 'products'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()
                ->withErrors(['quantity' => 'Maaf, stok produk tidak mencukupi (tersisa ' . $product->stock . ' pcs).'])
                ->withInput();
        }

        // Simpan pelanggan baru atau perbarui data jika email sudah pernah memesan
        $customer = Customer::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]
        );

        $totalPrice = $product->price * $validated['quantity'];
        $orderCode = 'LM-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        Order::create([
            'order_code' => $orderCode,
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Kurangi stok produk otomatis
        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('store.index')->with('order_success', [
            'order_code' => $orderCode,
            'customer_name' => $customer->name,
            'product_name' => $product->name,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
        ]);
    }
}