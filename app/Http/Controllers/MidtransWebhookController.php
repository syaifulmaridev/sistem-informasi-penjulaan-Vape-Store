<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        /*
         * 1. Baca payload JSON atau form.
         */
        $payload = $request->json()->all();

        if (empty($payload)) {
            $payload = $request->all();
        }

        Log::info('MIDTRANS WEBHOOK MASUK', [
            'content_type' => $request->header('Content-Type'),
            'order_id' => $payload['order_id'] ?? null,
            'transaction_status' =>
                $payload['transaction_status'] ?? null,
            'fraud_status' => $payload['fraud_status'] ?? null,
        ]);

        /*
         * 2. Pastikan konfigurasi server key tersedia.
         */
        $serverKey = config('services.midtrans.server_key');

        if (! is_string($serverKey) || trim($serverKey) === '') {
            Log::error('MIDTRANS SERVER KEY BELUM DIKONFIGURASI');

            return response()->json([
                'message' => 'Konfigurasi Midtrans belum tersedia.',
            ], 500);
        }

        /*
         * 3. Validasi field wajib dari notifikasi.
         */
        $orderNumber = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if (
            $orderNumber === '' ||
            $statusCode === '' ||
            $grossAmount === '' ||
            $signature === ''
        ) {
            Log::warning('MIDTRANS DATA NOTIFIKASI TIDAK LENGKAP', [
                'order_id' => $orderNumber ?: null,
                'has_status_code' => $statusCode !== '',
                'has_gross_amount' => $grossAmount !== '',
                'has_signature' => $signature !== '',
            ]);

            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        /*
         * 4. Verifikasi signature Midtrans.
         */
        $expectedSignature = hash(
            'sha512',
            $orderNumber . $statusCode . $grossAmount . trim($serverKey)
        );

        if (! hash_equals($expectedSignature, $signature)) {
            Log::warning('MIDTRANS SIGNATURE TIDAK VALID', [
                'order_id' => $orderNumber,
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        /*
         * 5. Temukan pesanan berdasarkan order_number.
         */
        $order = Order::where('order_number', $orderNumber)->first();

        if (! $order) {
            Log::warning('MIDTRANS PESANAN TIDAK DITEMUKAN', [
                'order_id' => $orderNumber,
            ]);

            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        /*
         * 6. Cocokkan nominal transaksi.
         */
        if (! is_numeric($grossAmount) || (float) $grossAmount < 0) {
            Log::warning('MIDTRANS NOMINAL TIDAK VALID', [
                'order_id' => $orderNumber,
            ]);

            return response()->json([
                'message' => 'Nominal transaksi tidak valid.',
            ], 422);
        }

        $notifiedAmount = number_format(
            (float) $grossAmount,
            2,
            '.',
            ''
        );

        $orderAmount = number_format(
            (float) $order->total,
            2,
            '.',
            ''
        );

        if ($notifiedAmount !== $orderAmount) {
            Log::warning('MIDTRANS NOMINAL TIDAK COCOK', [
                'order_id' => $orderNumber,
                'notified_amount' => $notifiedAmount,
                'order_amount' => $orderAmount,
            ]);

            return response()->json([
                'message' => 'Nominal transaksi tidak sesuai.',
            ], 422);
        }

        /*
         * 7. Tentukan status pembayaran.
         */
        $transactionStatus = (string) (
            $payload['transaction_status'] ?? ''
        );

        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        $isPaid = $transactionStatus === 'settlement'
            || (
                $transactionStatus === 'capture'
                && $fraudStatus === 'accept'
            );

        if (! $isPaid) {
            Log::info('MIDTRANS STATUS BELUM LUNAS', [
                'order_id' => $orderNumber,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
            ]);

            // Status pending, deny, expire, dan cancel tidak
            // boleh ditandai lunas.
            return response()->json([
                'message' => 'Notifikasi berhasil diterima.',
            ], 200);
        }

        /*
         * 8. Perbarui status pembayaran secara transaksional.
         */
        try {
            $result = DB::transaction(function () use (
                $orderNumber,
                $payload
            ) {
                $lockedOrder = Order::where(
                    'order_number',
                    $orderNumber
                )->lockForUpdate()->first();

                if (! $lockedOrder) {
                    throw new \RuntimeException(
                        'Pesanan tidak ditemukan saat pembaruan.'
                    );
                }

                if ($lockedOrder->payment_status === 'paid') {
                    return 'already_paid';
                }

                if ($lockedOrder->status === 'cancelled') {
                    Log::warning(
                        'MIDTRANS PEMBAYARAN UNTUK PESANAN DIBATALKAN',
                        ['order_id' => $orderNumber]
                    );

                    return 'cancelled';
                }

                $oldPaymentStatus = $lockedOrder->payment_status;

                $lockedOrder->payment_status = 'paid';
                $lockedOrder->save();

                ActivityLogger::log(
                    category: 'payment',
                    action: 'status_changed',
                    description:
                        "Pembayaran pesanan {$lockedOrder->order_number} dikonfirmasi oleh Midtrans.",
                    subject: $lockedOrder,
                    properties: [
                        'old_status' => $oldPaymentStatus,
                        'new_status' => 'paid',
                        'order_number' => $lockedOrder->order_number,
                        'transaction_status' =>
                            $payload['transaction_status'] ?? null,
                        'payment_type' =>
                            $payload['payment_type'] ?? null,
                        'transaction_id' =>
                            $payload['transaction_id'] ?? null,
                    ]
                );

                return 'updated';
            });

            Log::info('MIDTRANS PEMROSESAN SELESAI', [
                'order_id' => $orderNumber,
                'result' => $result,
            ]);

            return response()->json([
                'message' => 'Notifikasi pembayaran berhasil diproses.',
                'result' => $result,
            ], 200);
        } catch (Throwable $e) {
            Log::error('MIDTRANS GAGAL MEMPERBARUI PESANAN', [
                'order_id' => $orderNumber,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memperbarui status pembayaran.',
            ], 500);
        }
    }
}