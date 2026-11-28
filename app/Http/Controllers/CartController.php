<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        $items = $products->map(function ($product) use ($cart) {
            $quantity = (int) ($cart[$product->id]['quantity'] ?? 0);

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => (float) $product->price * $quantity,
            ];
        })->filter(fn ($item) => $item['quantity'] > 0);

        $total = $items->sum('subtotal');
        $cartCount = $items->sum('quantity');

        return view('store.cart.index', compact(
            'items', 'total', 'cartCount'
        ));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $cart = session()->get('cart', []);
        $currentQuantity = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQuantity = $currentQuantity + (int) $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia: '.$product->stock.' unit.'
            );
        }

        $cart[$product->id] = ['quantity' => $newQuantity];
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (! isset($cart[$product->id])) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if (! $product->is_active || $validated['quantity'] > $product->stock) {
            return back()->with(
                'error',
                'Jumlah tidak valid atau stok produk tidak mencukupi.'
            );
        }

        $cart[$product->id]['quantity'] = (int) $validated['quantity'];
        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}