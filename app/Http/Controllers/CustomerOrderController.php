<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    /**
     * Menampilkan riwayat pesanan pelanggan yang login.
     */
    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan milik pelanggan yang login.
     */
    public function show(Request $request, string $orderNumber)
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('store.orders.show', compact('order'));
    }
}
