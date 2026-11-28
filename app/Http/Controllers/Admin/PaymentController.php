<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => [
                'required',
                'in:unpaid,paid',
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->payment_status;
            $newStatus = $validated['payment_status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            // Status pembayaran hanya boleh ditandai paid
            // setelah pembayaran benar-benar diverifikasi.
            if ($newStatus === 'paid') {
                if ($lockedOrder->status === 'cancelled') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Pesanan yang dibatalkan tidak dapat ditandai sudah dibayar.',
                    ]);
                }

                if ($lockedOrder->status === 'completed'
                    && $oldStatus !== 'paid') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Periksa bukti pembayaran sebelum mengubah status pembayaran.',
                    ]);
                }
            }

            $lockedOrder->payment_status = $newStatus;
            $lockedOrder->save();

            ActivityLogger::log(
                category: 'payment',
                action: 'status_changed',
                description: "Status pembayaran pesanan {$lockedOrder->order_number} berubah dari {$oldStatus} menjadi {$newStatus}.",
                subject: $lockedOrder,
                properties: [
                    'order_number' => $lockedOrder->order_number,
                    'old_payment_status' => $oldStatus,
                    'new_payment_status' => $newStatus,
                    'amount' => (float) $lockedOrder->total,
                ],
            );
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}