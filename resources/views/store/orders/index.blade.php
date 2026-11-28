
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071127">
    <title>Riwayat Pesanan | REPUFF PADANG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    {{-- TOP BAR --}}
    <div class="bg-[#071127] text-white">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-slate-300 sm:gap-3">
                <svg class="h-4 w-4 shrink-0 text-blue-300"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>Padang, Sumatera Barat</span>
                <span class="hidden text-slate-600 sm:inline">|</span>
                <span class="hidden sm:inline">Informasi produk dan toko</span>
            </div>

            <div class="flex items-center gap-2 text-[10px] text-slate-300 sm:gap-3 sm:text-xs">
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 font-bold text-blue-300">
                    18+
                </span>
                <span>Khusus usia 18 tahun ke atas</span>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">

            <a href="{{ route('home') }}"
               class="flex min-w-0 items-center gap-3">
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

<a href="{{ route('home') }}"
   class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
    <svg class="h-4 w-4" viewBox="0 0 24 24"
         fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M19 12H5m7 7-7-7 7-7"/>
    </svg>
    <span>Kembali ke Beranda</span>
</a>

        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-[1200px] px-4 py-7 sm:px-6 sm:py-10 lg:px-8">

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m5 12 4 4L19 6"/>
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- JIKA BELUM ADA PESANAN --}}
        @if ($orders->isEmpty())
            <section class="rounded-3xl border border-slate-200 bg-white px-5 py-14 text-center shadow-sm sm:px-8">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-10 w-10" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>

                <h2 class="mt-6 text-xl font-black sm:text-2xl">
                    Belum Ada Pesanan
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Kamu belum memiliki riwayat pesanan. Yuk, temukan produk favoritmu di REPUFF PADANG.
                </p>

                <a href="{{ route('home') }}"
                   class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                    Mulai Belanja
                    <svg class="h-4 w-4" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </a>
            </section>

        @else

            {{-- RINGKASAN --}}
            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-lg font-black text-slate-900">
                        Pesanan Kamu
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Daftar transaksi yang pernah kamu buat.
                    </p>
                </div>

                <p class="text-xs font-medium text-slate-500">
                    Menampilkan {{ $orders->count() }} pesanan pada halaman ini
                </p>
            </div>

            {{-- DAFTAR PESANAN --}}
            <div class="space-y-5">
                @foreach ($orders as $order)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:border-blue-200 hover:shadow-md">

                        {{-- BAGIAN ATAS KARTU --}}
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-start sm:p-6">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M7 3h10l4 4v14H3V3h4Zm0 0v5h10V3M7 13h10M7 17h7"/>
                                        </svg>
                                    </span>

                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                            Nomor Pesanan
                                        </p>
                                        <p class="mt-0.5 break-all text-sm font-extrabold text-blue-700 sm:text-base">
                                            {{ $order->order_number }}
                                        </p>
                                    </div>
                                </div>

                                <p class="mt-3 flex items-center gap-2 text-xs text-slate-500 sm:text-sm">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            {{-- BADGE STATUS --}}
                            <div class="flex flex-wrap gap-2 sm:justify-end">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold
                                    {{ $order->status === 'completed'
                                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200'
                                        : ($order->status === 'cancelled'
                                            ? 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-200'
                                            : 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200') }}">
                                    <span class="h-1.5 w-1.5 rounded-full
                                        {{ $order->status === 'completed'
                                            ? 'bg-emerald-500'
                                            : ($order->status === 'cancelled'
                                                ? 'bg-red-500'
                                                : 'bg-blue-500') }}">
                                    </span>
                                    {{ match ($order->status) {
                                        'pending' => 'Menunggu Diproses',
                                        'processing' => 'Sedang Diproses',
                                        'shipped' => 'Pesanan Dikirim',
                                        'completed' => 'Pesanan Selesai',
                                        'cancelled' => 'Pesanan Dibatalkan',
                                        default => ucfirst(str_replace('_', ' ', $order->status)),
                                    } }}
                                </span>

                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold
                                    {{ $order->payment_status === 'paid'
                                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200'
                                        : 'bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200' }}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2">
                                        @if ($order->payment_status === 'paid')
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="m5 12 4 4L19 6"/>
                                        @else
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                        @endif
                                    </svg>
                                    {{ $order->payment_status === 'paid' ? 'Pembayaran Lunas' : 'Belum Lunas' }}
                                </span>
                            </div>
                        </div>

                        {{-- BAGIAN BAWAH KARTU --}}
                        <div class="flex flex-col justify-between gap-5 p-5 sm:flex-row sm:items-center sm:px-6 sm:py-5">
                            <div class="grid flex-1 grid-cols-2 gap-4 sm:max-w-md">
                                <div class="rounded-xl bg-slate-50 p-3.5">
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 7h18v14H3zM3 7l2-4h14l2 4M8 11h8"/>
                                        </svg>
                                        Jenis Produk
                                    </div>
                                    <p class="mt-2 text-lg font-black text-slate-900">
                                        {{ $order->items_count }}
                                        <span class="text-xs font-medium text-slate-500">jenis</span>
                                    </p>
                                </div>

                                <div class="rounded-xl bg-blue-50/70 p-3.5">
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" d="M3 10h18"/>
                                        </svg>
                                        Total Pesanan
                                    </div>
                                    <p class="mt-2 break-words text-base font-black text-blue-700 sm:text-lg">
                                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('customer.orders.show', $order->order_number) }}"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:w-auto">
                                Lacak Pesanan
                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </a>
                        </div>

                    </article>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            @if ($orders->hasPages())
                <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    {{ $orders->links() }}
                </div>
            @endif

        @endif

        {{-- TOMBOL KEMBALI --}}
        <div class="mt-8 flex justify-center">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-600">
                <svg class="h-4 w-4" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 12H5m7 7-7-7 7-7"/>
                </svg>
                Kembali ke halaman utama
            </a>
        </div>

    </main>

    {{-- FOOTER --}}
    <footer class="mt-10 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1200px] flex-col items-center justify-between gap-2 px-4 py-6 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <a href="{{ route('home') }}" class="text-sm font-black tracking-tight">
                REPUFF <span class="text-blue-600">PADANG</span>
            </a>
            <p class="text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG. Semua hak dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>