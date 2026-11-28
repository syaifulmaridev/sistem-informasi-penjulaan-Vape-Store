<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelacakan Pesanan | REPUFF PADANG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

@php
    $paymentPaid = $order->payment_status === 'paid';


$statusLabel = match ($order->status) {
    'pending' => 'Menunggu',
    'shipped' => 'Pesanan Dikirim',
    'completed' => 'Pesanan Selesai',
    'cancelled' => 'Pesanan Dibatalkan',
    default => ucfirst($order->status),
};


    $steps = [
        ['title' => 'Pesanan Dibuat', 'description' => 'Pesanan berhasil dibuat.'],
        ['title' => 'Pembayaran Berhasil', 'description' => 'Pembayaran telah dikonfirmasi.'],
        ['title' => 'Sedang Diproses', 'description' => 'Pesanan sedang disiapkan penjual.'],
        ['title' => 'Pesanan Dikirim', 'description' => 'Pesanan telah diserahkan kepada kurir.'],
        ['title' => 'Pesanan Selesai', 'description' => 'Pesanan telah selesai.'],
    ];


$completedStages = match ($order->status) {
    'pending' => $paymentPaid ? 2 : 1,
    'shipped' => 4,
    'completed' => 5,
    'cancelled' => 0,
    default => 1,
};

$progressPercent = match ($order->status) {
    'shipped' => 75,
    'completed' => 100,
    default => $paymentPaid ? 25 : 0,
};

@endphp

{{-- TOP BAR --}}
<div class="bg-[#071127] text-white">
    <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-slate-300 sm:gap-3">
            <svg class="h-4 w-4 shrink-0 text-blue-300" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                <circle cx="12" cy="10" r="2.5"/>
            </svg>
            <span>Padang, Sumatera Barat</span>
            <span class="hidden text-slate-600 sm:inline">|</span>
            <span class="hidden sm:inline">Informasi produk dan toko</span>
        </div>

        <div class="flex items-center gap-2 text-[10px] text-slate-300 sm:gap-3 sm:text-xs">
            <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 font-bold text-blue-300">18+</span>
            <span>Khusus usia 18 tahun ke atas</span>
        </div>
    </div>
</div>

{{-- NAVBAR --}}
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <img src="{{ asset('images/logo-repuff.jpeg') }}"
                 alt="Logo REPUFF PADANG"
                 class="h-11 w-11 shrink-0 rounded-full border border-slate-200 object-cover sm:h-12 sm:w-12">

            <div class="min-w-0">
                <div class="whitespace-nowrap text-base font-extrabold tracking-tight sm:text-lg">
                    REPUFF <span class="text-blue-600">PADANG</span>
                </div>
                <p class="mt-0.5 hidden text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:block">
                    CARI ENAKNYA, BUKAN HARGANYA
                </p>
            </div>
        </a>
    </div>
</header>

<main class="mx-auto max-w-[1200px] space-y-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">

    <a href="{{ route('customer.orders.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">
        ← Kembali ke Pesanan Saya
    </a>

    {{-- HEADER PESANAN --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm font-medium text-slate-500">Pelacakan Pesanan</p>

                <h1 class="mt-2 break-all text-xl font-black sm:text-2xl">
                    {{ $order->order_number }}
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-bold
                {{ $order->status === 'completed'
                    ? 'bg-emerald-100 text-emerald-700'
                    : ($order->status === 'cancelled'
                        ? 'bg-red-100 text-red-700'
                        : 'bg-blue-100 text-blue-700') }}">
                {{ $statusLabel }}
            </span>
        </div>
    </section>

    {{-- TIMELINE TRACKING --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-lg font-black">Status Perjalanan Pesanan</h2>
        <p class="mt-1 text-sm text-slate-500">
            Pantau tahapan pesananmu dari awal hingga selesai.
        </p>

        @if ($order->status === 'cancelled')
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="font-bold text-red-800">Pesanan Dibatalkan</p>
                <p class="mt-1 text-sm text-red-700">
                    Pesanan ini telah dibatalkan dan tidak melanjutkan proses pengiriman.
                </p>
            </div>
        @else
            {{-- TIMELINE HORIZONTAL: MENYAMPING DI DESKTOP DAN HP --}}
            <div class="mt-10 overflow-x-auto pb-4">
                <div class="min-w-[760px] px-3">
                    <div class="relative">
                        {{-- Garis dasar --}}
                        <div class="absolute left-[10%] right-[10%] top-6 h-1 rounded-full bg-slate-200"></div>

                        {{-- Garis progres --}}
                        <div class="absolute left-[10%] top-6 h-1 rounded-full bg-emerald-500 transition-all duration-300"
                             style="width: {{ $progressPercent * 0.8 }}%"></div>

                        <div class="relative grid grid-cols-5 gap-3">
                            @foreach ($steps as $index => $step)
                                @php
                                    $done = $index < $completedStages;
                                    $active = $index === $completedStages && $completedStages < 5;
                                @endphp

                                <div class="flex min-w-0 flex-col items-center text-center">
                                    <div class="z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2
                                        {{ $done
                                            ? 'border-emerald-500 bg-emerald-500 text-white'
                                            : ($active
                                                ? 'border-blue-600 bg-blue-50 text-blue-700'
                                                : 'border-slate-200 bg-white text-slate-400') }}">
                                        @if ($done)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                            </svg>
                                        @elseif ($index === 0)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                                <path stroke-linecap="round" d="M9 4V2h6v2M8 10h8m-8 4h8"/>
                                            </svg>
                                        @elseif ($index === 1)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                                <path stroke-linecap="round" d="M3 10h18"/>
                                            </svg>
                                        @elseif ($index === 2)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm-8 4.5 8 4.5 8-4.5M12 12v9"/>
                                            </svg>
                                        @elseif ($index === 3)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 7h11v11H3zM14 11h4l3 4v3h-7z"/>
                                                <circle cx="7" cy="19" r="2"/>
                                                <circle cx="18" cy="19" r="2"/>
                                            </svg>
                                        @else
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="10"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m7 12 3 3 7-7"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <p class="mt-3 max-w-[140px] text-xs font-bold leading-5
                                        {{ $done || $active ? 'text-slate-900' : 'text-slate-400' }}">
                                        {{ $step['title'] }}
                                    </p>

                                    <p class="mt-1 max-w-[140px] text-xs leading-5 text-slate-500">
                                        {{ $step['description'] }}
                                    </p>

                                    @if ($active)
                                        <span class="mt-2 rounded-full bg-blue-50 px-2 py-1 text-[11px] font-semibold text-blue-700">
                                            Sedang berlangsung
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if (!$paymentPaid)
                <div class="mt-7 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Pembayaran belum dikonfirmasi. Status pengiriman akan mengikuti pembaruan pembayaran dan status pesanan.
                </div>
            @endif
        @endif
    </section>

    {{-- INFORMASI PENGIRIMAN --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-lg font-black">Informasi Pengiriman</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Nama penerima</p>
                <p class="mt-1 font-semibold">{{ $order->recipient_name }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nomor telepon</p>
                <p class="mt-1 font-semibold">{{ $order->phone }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-slate-500">Alamat pengiriman</p>
                <p class="mt-1 whitespace-pre-line break-words font-medium">{{ $order->shipping_address }}</p>
            </div>

            @if ($order->notes)
                <div class="sm:col-span-2">
                    <p class="text-sm text-slate-500">Catatan</p>
                    <p class="mt-1 whitespace-pre-line break-words">{{ $order->notes }}</p>
                </div>
            @endif

            <div class="sm:col-span-2 border-t border-slate-100 pt-4">
                <p class="text-sm text-slate-500">Kurir dan nomor resi</p>
                <p class="mt-1 text-sm text-slate-600">
                    Informasi kurir dan nomor resi akan ditampilkan setelah tersedia.
                </p>
            </div>
        </div>
    </section>

    {{-- RINCIAN PRODUK DAN PEMBAYARAN --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-lg font-black">Rincian Pesanan</h2>

        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($order->items as $item)
                <div class="flex justify-between gap-4 py-4">
                    <div class="min-w-0">
                        <p class="break-words font-semibold">{{ $item->product_name }}</p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $item->quantity }} unit ×
                            Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <p class="shrink-0 text-sm font-bold">
                        Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">
                    Tidak ada rincian produk pada pesanan ini.
                </p>
            @endforelse
        </div>

        <div class="space-y-3 border-t border-slate-200 pt-4 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Subtotal produk</span>
                <span class="font-semibold">
                    Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Ongkos kirim</span>
                <span class="font-semibold">
                    Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-t border-slate-200 pt-4">
                <span class="font-bold">Total pembayaran</span>
                <span class="text-lg font-black text-blue-700">
                    Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 pt-2">
                <span class="text-slate-500">Status pembayaran</span>
                <span class="font-bold {{ $paymentPaid ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $paymentPaid ? 'Lunas' : 'Belum lunas' }}
                </span>
            </div>
        </div>
    </section>

    <div class="pb-2 text-center">
        <a href="{{ route('customer.orders.index') }}"
           class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
            Kembali ke Daftar Pesanan
        </a>
    </div>

</main>

<footer class="mt-8 border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
    © {{ date('Y') }} REPUFF PADANG
</footer>

</body>
</html>