<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | REPUFF PADANG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-slate-900">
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

   
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">

        <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-x-5 gap-y-3 px-5 py-3 lg:px-6">

            {{-- LOGO --}}

            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">

                <img

                    src="{{ asset('images/logo-repuff.jpeg') }}"

                    alt="Logo REPUFF PADANG"

                    class="h-11 w-11 rounded-full object-cover"

                >

                <span>

                    <span class="block whitespace-nowrap text-base font-extrabold tracking-tight">

                        REPUFF <span class="text-blue-600">PADANG</span>

                    </span>

                    <span class="mt-0.5 block whitespace-nowrap text-[10px] font-medium uppercase tracking-wide text-slate-500">

                        Cari enaknya, bukan harganya

                    </span>

                </span>

            </a>

            <a href="{{ route('home') }}"
           class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">
            ← Lanjut Belanja
        </a>

        </div>

    </header>


    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600">
                Keranjang Belanja
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight">
                Produk pilihanmu
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Periksa produk dan jumlahnya sebelum melanjutkan.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50
                        p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50
                        p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50
                        p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($items->isEmpty())
            <section class="rounded-2xl border border-gray-200 bg-white
                            px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center
                            justify-center rounded-full bg-gray-100 text-3xl">
                    🛒
                </div>
                <h2 class="text-xl font-bold">Keranjangmu masih kosong</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Yuk, pilih produk yang ingin kamu beli.
                </p>
                <a href="{{ route('home') }}"
                   class="mt-6 inline-flex rounded-xl bg-blue-600 px-6 py-3
                          font-semibold text-white hover:bg-blue-700">
                    Jelajahi Produk
                </a>
            </section>
        @else
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

                <section class="space-y-4 lg:col-span-2">
                    @foreach ($items as $item)
                        @php
                            $product = $item['product'];
                        @endphp

                        <article class="rounded-2xl border border-gray-200
                                        bg-white p-4 sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row">
                                <a href="{{ route('store.products.show', $product->slug) }}"
                                   class="flex h-32 w-full shrink-0 items-center
                                          justify-center overflow-hidden rounded-xl
                                          bg-gray-100 sm:w-32">
                                    @if ($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-contain"
                                        >
                                    @else
                                        <span class="text-sm text-gray-400">
                                            Tidak ada gambar
                                        </span>
                                    @endif
                                </a>

                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold uppercase
                                              tracking-wide text-blue-600">
                                        {{ $product->category->name ?? 'Produk' }}
                                    </p>

                                    <a href="{{ route('store.products.show', $product->slug) }}"
                                       class="mt-1 block font-bold hover:text-blue-600">
                                        {{ $product->name }}
                                    </a>

                                    <p class="mt-2 text-lg font-black">
                                        Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Stok tersedia: {{ $product->stock }}
                                    </p>

                                    <div class="mt-4 flex flex-wrap items-end
                                                justify-between gap-4">
                                        <form
                                            action="{{ route('cart.update', $product) }}"
                                            method="POST"
                                            class="flex items-end gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                       
                                        <div>
                                            <label
                                                for="qty-{{ $product->id }}"
                                                class="mb-1 block text-xs text-gray-500"
                                            >
                                                Jumlah
                                            </label>

                                            <div class="flex h-10 items-center overflow-hidden rounded-xl border border-gray-300 bg-white">
                                                {{-- KURANGI --}}
                                                <button
                                                    type="button"
                                                    onclick="changeQuantity({{ $product->id }}, -1)"
                                                    class="flex h-full w-9 items-center justify-center text-lg font-semibold text-slate-600 transition hover:bg-slate-100"
                                                    aria-label="Kurangi jumlah"
                                                >
                                                    −
                                                </button>

                                                {{-- JUMLAH --}}
                                                <input
                                                    id="qty-{{ $product->id }}"
                                                    type="number"
                                                    name="quantity"
                                                    min="1"
                                                    max="{{ $product->stock }}"
                                                    value="{{ $item['quantity'] }}"
                                                    required
                                                    class="h-full w-10 border-0 p-0 text-center text-sm font-semibold focus:ring-0"
                                                >

                                                {{-- TAMBAH --}}
                                                <button
                                                    type="button"
                                                    onclick="changeQuantity({{ $product->id }}, 1)"
                                                    class="flex h-full w-9 items-center justify-center text-lg font-semibold text-blue-600 transition hover:bg-blue-50"
                                                    aria-label="Tambah jumlah"
                                                >
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                            <button
                                                type="submit"
                                                class="rounded-lg border border-gray-300
                                                       px-3 py-2 text-sm font-semibold
                                                       hover:bg-gray-50"
                                            >
                                                Perbarui
                                            </button>
                                        </form>

                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">
                                                Subtotal
                                            </p>
                                            <p class="font-bold">
                                                Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </p>

                                            <form
                                                action="{{ route('cart.remove', $product) }}"
                                                method="POST"
                                                class="mt-2"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-sm font-semibold
                                                           text-red-600 hover:text-red-800"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                <aside class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                    <h2 class="text-lg font-bold">Ringkasan belanja</h2>

                    <div class="mt-5 flex justify-between gap-4 text-sm text-gray-600">
                        <span>Total item</span>
                        <span>{{ $cartCount }} unit</span>
                    </div>

                    <div class="mt-4 flex justify-between gap-4 text-sm text-gray-600">
                        <span>Subtotal produk</span>
                        <span class="font-semibold text-slate-900">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="my-5 border-t border-gray-200"></div>

                    <div class="flex items-start justify-between gap-4">
                        <span class="font-bold">Total sementara</span>
                        <span class="text-right text-xl font-black">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-gray-500">
                        Ongkos kirim dan biaya lainnya belum dihitung.
                    </p>


                    <a
                        href="{{ route('checkout.index') }}"
                        class="mt-6 block w-full rounded-xl bg-blue-600 px-5 py-3.5 text-center font-bold text-white transition hover:bg-blue-700"
                    >
                        Lanjut ke Checkout →
                    </a>
                </aside>
            </div>
        @endif
    </main>

    <footer class="mt-12 border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs
                    text-gray-500 sm:px-6">
            © {{ date('Y') }} REPUFF PADANG.
            CARI ENAKNYA, BUKAN HARGANYA.
        </div>
    </footer>

</body>
</html>