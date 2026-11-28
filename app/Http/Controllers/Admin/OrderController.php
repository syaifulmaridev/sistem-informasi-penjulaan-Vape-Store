<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items'])
            ->latest()
            ->paginate(15);

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $unpaidOrders = Order::where('payment_status', 'unpaid')->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'unpaidOrders'
        ));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:shipped,cancelled',
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedOrder->status;
            $newStatus = $validated['status'];

            if ($currentStatus === $newStatus) {
                return;
            }

            // Status final tidak dapat diubah kembali.
            if (in_array($currentStatus, ['shipped', 'completed', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan ini sudah final untuk pengelolaan saat ini.',
                ]);
            }

            // Hanya pesanan yang menunggu yang dapat langsung dikirim
            // atau dibatalkan.
            if ($currentStatus !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan tidak berada dalam status menunggu.',
                ]);
            }

            // Cegah pembatalan pesanan lunas tanpa proses refund.
            if (
                $newStatus === 'cancelled'
                && $lockedOrder->payment_status === 'paid'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan sudah dibayar. Periksa proses refund sebelum membatalkan.',
                ]);
            }

            // Pulihkan stok jika pesanan dibatalkan.
            if ($newStatus === 'cancelled') {
                $items = $lockedOrder->items()->get();

                foreach ($items as $item) {
                    if (!$item->product_id) {
                        continue;
                    }

                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        continue;
                    }

                    $oldStock = (int) $product->stock;
                    $quantityRestored = (int) $item->quantity;

                    $product->increment('stock', $quantityRestored);
                    $product->refresh();

                    ActivityLogger::log(
                        category: 'stock',
                        action: 'restored_by_cancellation',
                        description: "Stok {$product->name} dipulihkan dari {$oldStock} menjadi {$product->stock} karena pembatalan pesanan {$lockedOrder->order_number}.",
                        subject: $product,
                        properties: [
                            'old_stock' => $oldStock,
                            'new_stock' => (int) $product->stock,
                            'difference' => (int) $product->stock - $oldStock,
                            'quantity_restored' => $quantityRestored,
                            'order_number' => $lockedOrder->order_number,
                        ],
                    );
                }
            }

            // Simpan status pesanan.
            $lockedOrder->status = $newStatus;
            $lockedOrder->save();

            // Catat perubahan status.
            ActivityLogger::log(
                category: 'order',
                action: 'status_changed',
                description: "Status pesanan {$lockedOrder->order_number} berubah dari {$currentStatus} menjadi {$newStatus}.",
                subject: $lockedOrder,
                properties: [
                    'old_status' => $currentStatus,
                    'new_status' => $newStatus,
                    'order_number' => $lockedOrder->order_number,
                ],
            );
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}