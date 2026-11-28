<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Berhasil | REPUFF PADANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (
        $order->payment_status !== 'paid' &&
        $order->status !== 'cancelled' &&
        config('services.midtrans.client_key')
    )
        <script
            src="{{ config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>
    @endif
</head>

<body class="min-h-screen bg-gray-50 text-slate-900">

<header class="border-b border-gray-200 bg-white">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4">
        <a href="{{ route('home') }}" class="text-xl font-black">
            REPUFF <span class="text-blue-600">PADANG</span>
        </a>

        <a href="{{ route('home') }}"
           class="text-sm font-semibold text-slate-600 hover:text-blue-600">
            Kembali ke toko
        </a>
    </div>
</header>

<main class="mx-auto max-w-3xl px-5 py-12 sm:py-16">

    <section class="rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm sm:p-10">

        {{-- Ikon status --}}
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full
            {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}
            text-3xl">
            {{ $order->payment_status === 'paid' ? '✓' : '!' }}
        </div>

        <p class="mt-6 text-sm font-bold uppercase tracking-widest
            {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-blue-700' }}">
            {{ $order->payment_status === 'paid' ? 'Pembayaran berhasil' : 'Pesanan berhasil dibuat' }}
        </p>

        <h1 class="mt-2 text-3xl font-black tracking-tight">
            {{ $order->payment_status === 'paid' ? 'Terima kasih!' : 'Selesaikan Pesananmu' }}
        </h1>

        <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-gray-500">
            @if ($order->payment_status === 'paid')
                Pembayaran pesananmu sudah tercatat. Simpan nomor pesanan berikut sebagai referensi.
            @else
                Pesananmu sudah tersimpan. Lakukan pembayaran melalui metode yang tersedia untuk melanjutkan pesanan.
            @endif
        </p>

        {{-- Informasi pesanan --}}
        <div class="mt-8 rounded-xl bg-gray-50 p-5 text-left">

            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                Nomor pesanan
            </p>

            <p class="mt-2 break-all text-xl font-black text-blue-700">
                {{ $order->order_number }}
            </p>

            <div class="mt-5 border-t border-gray-200 pt-5">

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-gray-500">Nama penerima</span>
                    <span class="text-right font-semibold">
                        {{ $order->recipient_name }}
                    </span>
                </div>

                <div class="mt-3 flex justify-between gap-4 text-sm">
                    <span class="text-gray-500">Nomor telepon</span>
                    <span class="text-right font-semibold">
                        {{ $order->phone }}
                    </span>
                </div>

                <div class="mt-3 text-sm">
                    <p class="text-gray-500">Alamat pengiriman</p>
                    <p class="mt-1 break-words font-medium">
                        {{ $order->shipping_address }}
                    </p>
                </div>

                @if ($order->notes)
                    <div class="mt-3 text-sm">
                        <p class="text-gray-500">Catatan pesanan</p>
                        <p class="mt-1 break-words font-medium">
                            {{ $order->notes }}
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- Rincian produk --}}
        <div class="mt-6 rounded-xl border border-gray-200 p-5 text-left">

            <h2 class="font-bold">Rincian produk</h2>

            @foreach ($order->items as $item)
                <div class="mt-4 flex justify-between gap-4 text-sm">

                    <div class="min-w-0">
                        <p class="break-words font-semibold">
                            {{ $item->product_name }}
                        </p>

                        <p class="mt-1 text-gray-500">
                            {{ $item->quantity }} unit ×
                            Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <p class="shrink-0 font-semibold">
                        Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                    </p>

                </div>
            @endforeach

            <div class="mt-5 border-t border-gray-200 pt-4">

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-gray-500">Subtotal produk</span>
                    <span class="font-semibold">
                        Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-2 flex justify-between gap-4 text-sm">
                    <span class="text-gray-500">Ongkos kirim</span>
                    <span class="font-semibold">
                        Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-4 flex justify-between gap-4 border-t border-gray-200 pt-4">
                    <span class="font-bold">Total pembayaran</span>
                    <span class="text-lg font-black text-blue-700">
                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                    </span>
                </div>

            </div>
        </div>

        {{-- Status pesanan dan pembayaran --}}
        <div class="mt-6 rounded-xl border p-4 text-left text-sm
            {{ $order->payment_status === 'paid'
                ? 'border-green-200 bg-green-50 text-green-800'
                : ($order->status === 'cancelled'
                    ? 'border-red-200 bg-red-50 text-red-800'
                    : 'border-amber-200 bg-amber-50 text-amber-800') }}">

            <p class="font-bold">
                Status pesanan:
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </p>

            <p class="mt-1">
                Status pembayaran:
                {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum lunas' }}
            </p>

            @if ($order->status === 'cancelled')
                <p class="mt-2">
                    Pesanan ini telah dibatalkan sehingga pembayaran tidak dapat dilanjutkan.
                </p>
            @elseif ($order->payment_status === 'paid')
                <p class="mt-2">
                    Pembayaran telah tercatat. Silakan menunggu proses pesanan berikutnya.
                </p>
            @else
                <p class="mt-2">
                    Pesanan belum dianggap lunas sampai pembayaran dikonfirmasi oleh server.
                </p>
            @endif

        </div>

        {{-- Tombol pembayaran --}}
        @if ($order->payment_status !== 'paid' && $order->status !== 'cancelled')

            <div class="mt-6">

                @if (config('services.midtrans.client_key'))

                    <button
                        type="button"
                        id="pay-button"
                        class="inline-flex w-full items-center justify-center rounded-xl
                            bg-blue-600 px-6 py-3.5 font-bold text-white
                            transition hover:bg-blue-700 disabled:cursor-not-allowed
                            disabled:opacity-50 sm:w-auto"
                    >
                        Bayar Sekarang
                    </button>

                    <p id="payment-message"
                       role="status"
                       aria-live="polite"
                       class="mt-3 text-sm text-gray-600">
                    </p>

                @else

                    <p class="rounded-lg bg-gray-100 p-4 text-sm text-gray-600">
                        Pembayaran belum tersedia. Konfigurasi Client Key Midtrans Sandbox terlebih dahulu.
                    </p>

                @endif

            </div>

        @endif

        {{-- Kembali ke toko --}}
        <a href="{{ route('home') }}"
           class="mt-8 inline-flex w-full items-center justify-center rounded-xl
               border border-gray-200 bg-white px-6 py-3.5 font-bold
               text-slate-700 transition hover:bg-gray-50 sm:w-auto">
            Kembali Belanja
        </a>

    </section>

</main>

<footer class="border-t border-gray-200 bg-white py-6 text-center text-xs text-gray-500">
    © {{ date('Y') }} REPUFF PADANG
</footer>

@if (
    $order->payment_status !== 'paid' &&
    $order->status !== 'cancelled' &&
    config('services.midtrans.client_key')
)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('pay-button');
            const message = document.getElementById('payment-message');

            if (!button || !window.snap) {
                if (message) {
                    message.textContent =
                        'Layanan pembayaran belum berhasil dimuat. Silakan muat ulang halaman.';
                }
                return;
            }

            button.addEventListener('click', async function () {
                button.disabled = true;
                message.textContent = 'Menyiapkan pembayaran...';

                try {
                    const response = await fetch(
                        @json(route('payment.midtrans.create', $order->order_number)),
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            }
                        }
                    );

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            data.message || 'Gagal menyiapkan pembayaran.'
                        );
                    }

                    if (!data.snap_token) {
                        throw new Error('Token pembayaran tidak ditemukan.');
                    }

                    message.textContent = '';

                    window.snap.pay(data.snap_token, {
                        onSuccess: function () {
                            message.textContent =
                                'Pembayaran berhasil diproses. Status akhir akan dikonfirmasi oleh server.';
                            button.disabled = false;
                        },

                        onPending: function () {
                            message.textContent =
                                'Pembayaran masih menunggu penyelesaian.';
                            button.disabled = false;
                        },

                        onError: function () {
                            message.textContent =
                                'Pembayaran gagal. Silakan coba kembali.';
                            button.disabled = false;
                        },

                        onClose: function () {
                            message.textContent =
                                'Jendela pembayaran ditutup. Kamu bisa mencoba lagi.';
                            button.disabled = false;
                        }
                    });

                } catch (error) {
                    message.textContent =
                        error.message || 'Terjadi kesalahan saat memulai pembayaran.';
                    button.disabled = false;
                }
            });
        });
    </script>
@endif

</body>
</html>
