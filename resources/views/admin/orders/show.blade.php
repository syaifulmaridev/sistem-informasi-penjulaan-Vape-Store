
<x-app-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- HEADER --}}
            <section>
                <div class="flex justify-end">
                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>
                </div>

                @php
                    $statusStyle = match ($order->status) {
                        'pending' => 'bg-amber-100 text-amber-800',
                        'processing' => 'bg-blue-100 text-blue-800',
                        'shipped' => 'bg-violet-100 text-violet-800',
                        'completed' => 'bg-emerald-100 text-emerald-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                        default => 'bg-slate-100 text-slate-700',
                    };

                    $statusLabel = match ($order->status) {
                        'pending' => 'Menunggu',
                        'processing' => 'Diproses',
                        'shipped' => 'Dikirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst($order->status),
                    };

                    $paymentLabel = match ($order->payment_status) {
                        'paid' => 'Lunas',
                        'unpaid' => 'Belum dibayar',
                        default => ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unknown')),
                    };

                    // Admin dapat langsung mengirim atau membatalkan pesanan pending.
                    $availableStatuses = match ($order->status) {
                        'pending' => [
                            'shipped' => 'Dikirim',
                            'cancelled' => 'Batalkan Pesanan',
                        ],
                        default => [],
                    };
                @endphp

                <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">
                            REPUFF PADANG / TRANSAKSI
                        </p>

                        <h1 class="mt-2 break-words text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">
                            {{ $order->order_number }}
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            Dibuat pada {{ $order->created_at->format('d F Y, H:i') }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit shrink-0 items-center rounded-full px-4 py-2 text-xs font-bold {{ $statusStyle }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </section>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->has('status'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    {{ $errors->first('status') }}
                </div>
            @endif

            {{-- RINGKASAN --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Jumlah Unit</p>
                    <p class="mt-3 text-3xl font-bold text-slate-950">
                        {{ $order->items->sum('quantity') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Total unit dalam pesanan</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Pembelian</p>
                    <p class="mt-3 break-words text-2xl font-bold text-blue-700">
                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Total transaksi tersimpan</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Status Pembayaran</p>
                    <p class="mt-3 text-2xl font-bold
                        {{ $order->payment_status === 'paid'
                            ? 'text-emerald-700'
                            : ($order->payment_status === 'unpaid'
                                ? 'text-red-600'
                                : 'text-slate-700') }}">
                        {{ $paymentLabel }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Status pembayaran terpisah dari status pesanan
                    </p>
                </div>

            </section>

            {{-- DETAIL PESANAN --}}
            <section class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">

                {{-- KOLOM UTAMA --}}
                <div class="min-w-0 space-y-6">

                    {{-- INFORMASI PENERIMA --}}
                    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                            <h2 class="text-lg font-bold text-slate-950">
                                Informasi Penerima
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Informasi pengiriman pesanan pelanggan.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Nama penerima
                                </p>
                                <p class="mt-2 break-words font-semibold text-slate-900">
                                    {{ $order->recipient_name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Nomor telepon
                                </p>
                                <p class="mt-2 break-words font-semibold text-slate-900">
                                    {{ $order->phone }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Alamat pengiriman
                                </p>
                                <p class="mt-2 whitespace-pre-line break-words leading-6 text-slate-800">{{ $order->shipping_address }}</p>
                            </div>

                            @if ($order->notes)
                                <div class="sm:col-span-2">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Catatan pembeli
                                    </p>
                                    <p class="mt-2 whitespace-pre-line break-words leading-6 text-slate-800">{{ $order->notes }}</p>
                                </div>
                            @endif

                            <div class="border-t border-slate-100 pt-5 sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Akun pembeli
                                </p>
                                <p class="mt-2 break-words font-semibold text-slate-900">
                                    {{ $order->user?->name ?? 'Akun tidak tersedia' }}
                                </p>
                                <p class="mt-1 break-all text-sm text-slate-500">
                                    {{ $order->user?->email ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- RINCIAN PRODUK --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                            <h2 class="text-lg font-bold text-slate-950">
                                Produk yang Dipesan
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Rincian barang dalam transaksi ini.
                            </p>
                        </div>

                        @if ($order->items->isEmpty())
                            <div class="p-6 text-sm text-slate-500">
                                Tidak ada rincian produk pada pesanan ini.
                            </div>
                        @else
                            <div class="divide-y divide-slate-100">
                                @foreach ($order->items as $item)
                                    <div class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center sm:px-6">
                                        <div class="min-w-0">
                                            <p class="break-words font-bold text-slate-900">
                                                {{ $item->product_name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                SKU: {{ $item->sku ?: '-' }}
                                            </p>
                                            <p class="mt-2 text-sm text-slate-500">
                                                {{ $item->quantity }} unit
                                                × Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <p class="shrink-0 font-bold text-slate-950 sm:text-right">
                                            Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                </div>

                {{-- KOLOM SAMPING --}}
                <aside class="min-w-0 space-y-6">

                    {{-- KELOLA STATUS PESANAN --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-lg font-bold text-slate-950">
                            Kelola Status Pesanan
                        </h2>

                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            Admin dapat langsung mengirim atau membatalkan pesanan.
                        </p>

                        @if (count($availableStatuses))
                            <form action="{{ route('admin.orders.update', $order) }}"
                                  method="POST"
                                  class="mt-5 space-y-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="status"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Status berikutnya
                                    </label>

                                    <select id="status"
                                            name="status"
                                            required
                                            class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="" disabled selected>
                                            Pilih status baru
                                        </option>

                                        @foreach ($availableStatuses as $value => $label)
                                            <option value="{{ $value }}"
                                                @selected(old('status') === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit"
                                        class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                                        onclick="return confirm('Yakin ingin memperbarui status pesanan ini?')">
                                    Simpan Status
                                </button>

                                <p class="text-xs leading-5 text-slate-500">
                                    Pembatalan akan memulihkan stok produk yang tersedia.
                                    Pesanan yang sudah dibayar perlu diperiksa proses refund-nya.
                                </p>
                            </form>
                        @else
                            <div class="mt-5 rounded-xl bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-800">
                                    @if ($order->status === 'shipped')
                                        Pesanan sudah dikirim.
                                    @elseif ($order->status === 'cancelled')
                                        Pesanan sudah dibatalkan.
                                    @elseif ($order->status === 'completed')
                                        Pesanan sudah selesai.
                                    @else
                                        Status pesanan tidak dapat diubah dari halaman ini.
                                    @endif
                                </p>

                                <p class="mt-1 text-xs leading-5 text-slate-500">
                                    Pilihan perubahan status tidak tersedia untuk status saat ini.
                                </p>
                            </div>
                        @endif
                    </section>

                    {{-- RINGKASAN PEMBAYARAN --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-lg font-bold text-slate-950">
                            Ringkasan Pembayaran
                        </h2>

                        <div class="mt-5 flex justify-between gap-4 text-sm">
                            <span class="text-slate-500">Subtotal produk</span>
                            <span class="text-right font-semibold text-slate-900">
                                Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="mt-4 flex justify-between gap-4 text-sm">
                            <span class="text-slate-500">Ongkos kirim</span>
                            <span class="text-right font-semibold text-slate-900">
                                Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="my-5 border-t border-slate-200"></div>

                        <div class="flex items-start justify-between gap-3">
                            <span class="font-bold text-slate-950">Total</span>
                            <span class="break-words text-right text-xl font-black text-blue-700">
                                Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="mt-5 rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Status pesanan
                            </p>
                            <p class="mt-2 font-bold text-slate-900">
                                {{ $statusLabel }}
                            </p>

                            <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Status pembayaran
                            </p>
                            <p class="mt-2 font-bold
                                {{ $order->payment_status === 'paid'
                                    ? 'text-emerald-700'
                                    : ($order->payment_status === 'unpaid'
                                        ? 'text-red-700'
                                        : 'text-slate-700') }}">
                                {{ $paymentLabel }}
                            </p>
                        </div>

                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="text-sm font-bold text-amber-900">
                                Perhatian
                            </p>
                            <p class="mt-1 text-xs leading-5 text-amber-800">
                                Status pembayaran berbeda dari status pengiriman.
                                Pastikan pembayaran diperiksa sebelum pesanan diproses.
                            </p>
                        </div>
                    </section>

                </aside>
            </section>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG · Admin Panel
            </footer>

        </div>
    </div>
</x-app-layout>