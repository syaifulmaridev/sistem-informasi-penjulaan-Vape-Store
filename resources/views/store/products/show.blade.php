<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $product->name }} — katalog REPUFF PADANG.">
    <title>{{ $product->name }} — REPUFF PADANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-slate-900 antialiased">
<div class="relative border-b border-blue-400/20 bg-gradient-to-r from-[#050b1d] via-[#0a1632] to-[#071126] text-white">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-2 px-4 py-2.5 text-[11px] sm:flex-row sm:items-center sm:justify-between sm:gap-6 sm:px-6 sm:py-2 lg:px-8">
        {{-- INFORMASI LOKASI --}}
        <div class="flex min-w-0 flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-slate-300 sm:justify-start">
            <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>Padang, Sumatera Barat</span>
            </span>
            <span class="hidden h-3.5 w-px bg-white/20 sm:block" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 7h.01"/>
                </svg>
                <span>Informasi produk dan toko</span>
            </span>
        </div>

        {{-- INFORMASI USIA DAN KONTAK --}}
        <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-slate-300 sm:justify-end">
            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-white/10 bg-white/[0.05] px-2.5 py-1">
                <span class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-blue-500/20 px-1 text-[9px] font-bold text-blue-200">18+</span>
                <span>Khusus usia 18 tahun ke atas</span>
            </span>
            <span class="hidden h-3.5 w-px bg-white/20 sm:block" aria-hidden="true"></span>
            <a href="mailto:repuffpadang@example.com" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-1 transition-colors hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
                <span>Hubungi Kami</span>
            </a>
        </div>
    </div>
</div>

@php
    $cart = session()->get('cart', []);
    $cartCount = collect($cart)->sum(
        fn ($item) => (int) ($item['quantity'] ?? 0)
    );
@endphp

{{-- NAVBAR --}}
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto grid max-w-[1440px] grid-cols-[1fr_auto_1fr] items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">

        {{-- LOGO KIRI --}}
        <a href="{{ route('home') }}"
           class="flex min-w-0 items-center gap-2 sm:gap-3">
            <img
                src="{{ asset('images/logo-repuff.jpeg') }}"
                alt="Logo REPUFF PADANG"
                class="h-10 w-10 shrink-0 rounded-full object-cover sm:h-12 sm:w-12"
            >

            <span class="min-w-0">
                <span class="block whitespace-nowrap text-sm font-extrabold tracking-tight sm:text-lg">
                    REPUFF <span class="text-blue-600">PADANG</span>
                </span>
                <span class="mt-0.5 hidden text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:block">
                    Cari enaknya, bukan harganya
                </span>
            </span>
        </a>

        {{-- NAVIGASI TENGAH --}}
        <nav class="flex items-center justify-center gap-1 rounded-xl bg-slate-50 p-1 text-xs font-semibold sm:gap-2 sm:text-sm">
            <a href="{{ route('home') }}"
               class="rounded-lg px-3 py-2.5 text-slate-600 transition hover:bg-white hover:text-blue-600 sm:px-5">
                Beranda
            </a>

            <a href="{{ route('home') }}#katalog"
               class="rounded-lg bg-white px-3 py-2.5 text-blue-600 shadow-sm transition sm:px-5">
                Produk
            </a>
        </nav>

        {{-- KERANJANG UJUNG KANAN --}}
        <div class="flex justify-end">
            <a href="{{ route('cart.index') }}"
               class="relative inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 sm:px-4 sm:text-sm"
               aria-label="Keranjang, {{ $cartCount }} barang">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>

                <span class="hidden sm:inline">Keranjang</span>

                @if ($cartCount > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold text-white">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</header>

{{-- KONTEN UTAMA --}}
<main class="mx-auto max-w-[1320px] px-4 py-6 sm:px-6 sm:py-9 lg:px-8">

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <span>{{ session('success') }}</span>

            <a href="{{ route('cart.index') }}"
               class="font-bold underline">
                Lihat keranjang
            </a>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- BREADCRUMB --}}
    <nav aria-label="Breadcrumb"
         class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500 sm:text-sm">
        <a href="{{ route('home') }}" class="transition hover:text-blue-600">
            Beranda
        </a>
        <span>/</span>
        <a href="{{ route('home') }}#katalog" class="transition hover:text-blue-600">
            Produk
        </a>
        <span>/</span>
        <span class="font-semibold text-slate-800">
            {{ $product->name }}
        </span>
    </nav>

    {{-- DETAIL PRODUK --}}
    <section class="grid grid-cols-1 items-start gap-7 md:grid-cols-2 md:gap-10 lg:gap-14">

        {{-- FOTO PRODUK --}}
        <div class="min-w-0">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-3 sm:p-5">
                <div class="aspect-square overflow-hidden rounded-xl bg-white">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-contain p-4 sm:p-6"
                            fetchpriority="high"
                        >
                    @else
                        <div class="flex h-full flex-col items-center justify-center gap-3 text-slate-400">
                            <svg class="h-12 w-12"
                                 viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.3">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                            <p class="text-sm">Foto produk belum tersedia</p>
                        </div>
                    @endif
                </div>
            </div>

            <p class="mt-3 text-xs leading-5 text-slate-500">
                Foto produk ditampilkan sesuai gambar yang tersimpan di katalog toko.
            </p>
        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="min-w-0">

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
                {{ $product->category?->name ?? 'Produk' }}
            </p>

            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl lg:text-4xl">
                {{ $product->name }}
            </h1>

            @if ($product->is_featured)
                <span class="mt-3 inline-flex rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    Produk unggulan
                </span>
            @endif

            {{-- HARGA --}}
            <div class="mt-5 border-y border-slate-200 py-5 sm:mt-6">
                <p class="text-sm text-slate-500">Harga produk</p>

                <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-950">
                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                </p>
            </div>

            {{-- STOK --}}
            <div class="mt-5 flex items-center justify-between gap-4">
                <span class="text-sm text-slate-500">Ketersediaan</span>

                @if ($product->stock > 0 && $product->is_active)
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Stok tersedia
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-red-600">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        Stok habis
                    </span>
                @endif
            </div>

            <div class="mt-3 flex items-center justify-between gap-4">
                <span class="text-sm text-slate-500">SKU</span>
                <span class="text-sm font-semibold text-slate-800">
                    {{ $product->sku }}
                </span>
            </div>

            {{-- DESKRIPSI --}}

<div class="mt-6">
    <h2 class="text-base font-bold text-slate-900">
        Deskripsi produk
    </h2>

    <div class="mt-3 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-7 text-slate-600 sm:p-5">
        @if (filled($product->description))
            {!! nl2br(e($product->description)) !!}
        @else
            <p class="text-slate-400 italic">
                Deskripsi produk belum tersedia.
            </p>
        @endif
    </div>
</div>
            {{-- FORM KERANJANG --}}
            @if ($product->is_active && $product->stock > 0)
                <form action="{{ route('cart.add', $product) }}"
                      method="POST"
                      class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                    @csrf

                    <label for="quantity"
                           class="mb-3 block text-sm font-bold text-slate-900">
                        Jumlah produk
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        {{-- KONTROL JUMLAH MINUS DAN PLUS --}}
                        <div class="flex h-12 shrink-0 items-center overflow-hidden rounded-xl border border-slate-300 bg-white sm:w-36">

                            <button
                                type="button"
                                data-quantity-minus
                                class="flex h-full w-11 shrink-0 items-center justify-center text-lg font-semibold text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="Kurangi jumlah"
                            >
                                −
                            </button>

                            <input
                                id="quantity"
                                type="number"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="{{ $product->stock }}"
                                step="1"
                                required
                                inputmode="numeric"
                                class="h-full w-full min-w-0 border-0 bg-transparent p-0 text-center text-sm font-bold text-slate-900 focus:ring-0"
                            >

                            <button
                                type="button"
                                data-quantity-plus
                                class="flex h-full w-11 shrink-0 items-center justify-center text-lg font-semibold text-blue-600 transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="Tambah jumlah"
                            >
                                +
                            </button>
                        </div>

                        {{-- TAMBAH KE KERANJANG --}}
                        <button
                            type="submit"
                            class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <svg class="h-5 w-5"
                                 viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Stok tersedia: {{ $product->stock }} unit.
                    </p>

                    @error('quantity')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </form>
            @else
                <div class="mt-7 rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-700">
                        Produk ini sedang tidak tersedia untuk dibeli.
                    </p>
                </div>
            @endif

            {{-- TOMBOL BAWAH --}}
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>

                    Lihat Keranjang

                    @if ($cartCount > 0)
                        <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs text-blue-700">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('home') }}#katalog"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                    Lanjut Belanja
                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <p class="mt-5 text-xs leading-5 text-slate-500">
                Produk vape ditujukan untuk orang dewasa sesuai ketentuan yang berlaku.
            </p>
        </div>
    </section>
</main>

{{-- FOOTER --}}
<footer class="mt-8 border-t border-slate-200 bg-slate-50">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-3 px-5 py-6 sm:flex-row sm:items-center sm:justify-between lg:px-8">
        <a href="{{ route('home') }}"
           class="flex items-center gap-3">
            <img
                src="{{ asset('images/logo-repuff.jpeg') }}"
                alt="Logo REPUFF PADANG"
                class="h-10 w-10 rounded-full object-cover"
            >

            <span>
                <span class="block text-sm font-extrabold">
                    REPUFF <span class="text-blue-600">PADANG</span>
                </span>
                <span class="mt-1 block text-xs text-slate-500">
                    Cari enaknya, bukan harganya.
                </span>
            </span>
        </a>

        <p class="text-xs text-slate-500">
            © {{ date('Y') }} REPUFF PADANG.
        </p>
    </div>
</footer>

{{-- JAVASCRIPT TOMBOL JUMLAH --}}
<script>
    (() => {
        const quantityInput = document.getElementById('quantity');
        const minusButton = document.querySelector('[data-quantity-minus]');
        const plusButton = document.querySelector('[data-quantity-plus]');

        if (!quantityInput || !minusButton || !plusButton) {
            return;
        }

        const minQuantity = Number(quantityInput.min) || 1;
        const maxQuantity = Number(quantityInput.max) || Infinity;

        function normalizeQuantity() {
            let quantity = Number.parseInt(quantityInput.value, 10);

            if (!Number.isFinite(quantity)) {
                quantity = minQuantity;
            }

            quantity = Math.max(minQuantity, Math.min(maxQuantity, quantity));
            quantityInput.value = quantity;

            minusButton.disabled = quantity <= minQuantity;
            plusButton.disabled = quantity >= maxQuantity;
        }

        minusButton.addEventListener('click', () => {
            const current = Number.parseInt(quantityInput.value, 10) || minQuantity;
            quantityInput.value = Math.max(minQuantity, current - 1);
            normalizeQuantity();
        });

        plusButton.addEventListener('click', () => {
            const current = Number.parseInt(quantityInput.value, 10) || minQuantity;
            quantityInput.value = Math.min(maxQuantity, current + 1);
            normalizeQuantity();
        });

        quantityInput.addEventListener('input', normalizeQuantity);
        quantityInput.addEventListener('change', normalizeQuantity);

        normalizeQuantity();
    })();
</script>

</body>
</html>