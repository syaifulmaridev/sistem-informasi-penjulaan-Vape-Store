<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Katalog produk REPUFF PADANG.">

    <title>REPUFF PADANG — Katalog Produk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-white text-slate-900 antialiased">

{{-- TOP BAR INFORMASI TOKO --}}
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

{{-- NAVBAR --}}
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">

        {{-- LOGO --}}
        <a href="{{ route('home') }}"
           class="flex min-w-0 shrink items-center gap-2 sm:gap-3">
            <img
                src="{{ asset('images/logo-repuff.jpeg') }}"
                alt="Logo REPUFF PADANG"
                class="h-10 w-10 shrink-0 rounded-full object-cover sm:h-12 sm:w-12"
            >

            <span class="min-w-0">
                <span class="block whitespace-nowrap text-sm font-extrabold tracking-tight sm:text-lg">
                    REPUFF <span class="text-blue-600">PADANG</span>
                </span>
                <span class="mt-0.5 block text-[9px] font-medium uppercase tracking-wide text-slate-500 sm:text-xs">
                    Cari enaknya, bukan harganya
                </span>
            </span>
        </a>

        {{-- NAVIGASI DESKTOP --}}
        <nav class="hidden items-center gap-1 rounded-xl bg-slate-50 p-1 text-sm font-semibold text-slate-600 md:flex">
            <a href="{{ route('home') }}" data-nav="home"
               class="store-nav-link rounded-lg px-4 py-2.5 transition hover:bg-white hover:text-blue-600">
                Beranda
            </a>

            <a href="{{ route('home') }}#kategori" data-nav="kategori"
               class="store-nav-link rounded-lg px-4 py-2.5 transition hover:bg-white hover:text-blue-600">
                Kategori
            </a>

                        <a href="{{ route('home') }}#katalog" data-nav="katalog"
               class="store-nav-link rounded-lg px-4 py-2.5 transition hover:bg-white hover:text-blue-600">
                Produk
            </a>
        </nav>

        {{-- TOMBOL KANAN --}}
        <div class="flex shrink-0 items-center gap-2">

            {{-- KERANJANG --}}
            <a href="{{ route('cart.index') }}"
               class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-slate-700 transition hover:border-blue-500 hover:text-blue-600 sm:h-11 sm:w-11"
               aria-label="Buka keranjang">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="21" height="21" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </a>

            {{-- TOMBOL MENU HP --}}
            <button
                id="mobile-menu-button"
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-slate-800 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 md:hidden"
                aria-label="Buka menu navigasi"
                aria-controls="mobile-menu"
                aria-expanded="false"
            >
                <svg id="menu-open-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2"
                     aria-hidden="true">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg id="menu-close-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     class="hidden h-6 w-6"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2"
                     aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>

            {{-- AKUN DESKTOP --}}
            <div class="hidden items-center gap-2 md:flex">
                @auth
                    @if (auth()->user()->hasRole('customer'))
                        <a href="{{ route('customer.orders.index') }}"
                           class="whitespace-nowrap rounded-lg border border-blue-200 bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                            Riwayat Pesanan
                        </a>
                    @endif

{{-- NAMA PENGGUNA --}}
{{-- DROPDOWN AKUN BREEZE --}}
<div class="relative"
     x-data="{ open: false }">

    <button
        type="button"
        @click="open = !open"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 transition hover:border-blue-300 hover:bg-slate-50"
        :aria-expanded="open.toString()"
    >
        <span class="text-right">
            <span class="block max-w-36 truncate text-sm font-semibold text-slate-900">
                {{ auth()->user()->name }}
            </span>

            <span class="block text-xs text-slate-500">
                {{ auth()->user()->hasRole('customer') ? 'Pelanggan' : 'Administrator' }}
            </span>
        </span>

        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </span>

        <svg class="h-4 w-4 text-slate-500 transition"
             :class="{ 'rotate-180': open }"
             viewBox="0 0 20 20"
             fill="currentColor"
             aria-hidden="true">
            <path fill-rule="evenodd"
                  d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z"
                  clip-rule="evenodd"/>
        </svg>
    </button>

    {{-- ISI DROPDOWN --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="absolute right-0 z-50 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg"
    >
        <div class="border-b border-slate-100 px-4 py-3">
            <p class="truncate text-sm font-semibold text-slate-900">
                {{ auth()->user()->name }}
            </p>
            <p class="truncate text-xs text-slate-500">
                {{ auth()->user()->email }}
            </p>
        </div>

        {{-- KELOLA PROFIL --}}
        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-2.5 text-sm text-slate-700 transition hover:bg-slate-50 hover:text-blue-600">
            Kelola Profil
        </a>

        {{-- LOG OUT BREEZE --}}
        <div class="border-t border-slate-100 pt-1">
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="block w-full px-4 py-2.5 text-left text-sm text-red-600 transition hover:bg-red-50"
                >
                    Log Out
                </button>
            </form>
        </div>
    </div>
</div>
                @else
                    <a href="{{ route('login') }}"
                       class="whitespace-nowrap rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- MENU HP --}}
    <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 pb-4 pt-3 md:hidden">
        <nav aria-label="Navigasi mobile" class="grid gap-1 text-sm font-semibold">

            <a href="{{ route('home') }}" data-nav="home"
               class="store-nav-link rounded-lg px-4 py-3 text-slate-700 transition hover:bg-slate-50 hover:text-blue-600">
                Beranda
            </a>

            <a href="{{ route('home') }}#kategori" data-nav="kategori"
               class="store-nav-link rounded-lg px-4 py-3 text-slate-700 transition hover:bg-slate-50 hover:text-blue-600">
                Kategori
            </a>

                        <a href="{{ route('home') }}#katalog" data-nav="katalog"
               class="store-nav-link rounded-lg px-4 py-3 text-slate-700 transition hover:bg-slate-50 hover:text-blue-600">
                Produk
            </a>

            <div class="my-2 border-t border-slate-200"></div>

            @auth
                @if (auth()->user()->hasRole('customer'))
                    <a href="{{ route('customer.orders.index') }}"
                       class="rounded-lg px-4 py-3 text-slate-700 transition hover:bg-slate-50">
                        Riwayat Pesanan
                    </a>
                @endif

<div class="rounded-lg px-4 py-3">
    <span class="block font-semibold text-slate-900">
        {{ auth()->user()->name }}
    </span>
    <span class="block text-xs text-slate-500">
        {{ auth()->user()->hasRole('customer') ? 'Pelanggan' : 'Administrator' }}
    </span>
</div>
            @else
                <a href="{{ route('login') }}"
                   class="rounded-lg border border-slate-300 px-4 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-50">
                    Masuk
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-lg bg-blue-600 px-4 py-3 text-center font-semibold text-white transition hover:bg-blue-700">
                    Daftar
                </a>
            @endauth
        </nav>
    </div>
</header>

{{-- JAVASCRIPT NAVBAR --}}
<script>
    (() => {
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        if (menuButton && mobileMenu) {
            const closeMenu = () => {
                mobileMenu.classList.add('hidden');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Buka menu navigasi');
                openIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');
            };

            menuButton.addEventListener('click', () => {
                const isOpen = menuButton.getAttribute('aria-expanded') === 'true';

                if (isOpen) {
                    closeMenu();
                } else {
                    mobileMenu.classList.remove('hidden');
                    menuButton.setAttribute('aria-expanded', 'true');
                    menuButton.setAttribute('aria-label', 'Tutup menu navigasi');
                    openIcon?.classList.add('hidden');
                    closeIcon?.classList.remove('hidden');
                }
            });

            mobileMenu.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    closeMenu();
                }
            });
        }

        // Menandai menu yang sedang aktif.
        const links = document.querySelectorAll('[data-nav]');

        function setActiveLink() {
            const hash = window.location.hash;
            let active = 'home';

            if (hash === '#katalog') active = 'katalog';
            else if (hash === '#kategori') active = 'kategori';
            else if (hash) active = '';

            links.forEach((link) => {
                const isActive = link.dataset.nav === active;

                link.classList.toggle('bg-white', isActive);
                link.classList.toggle('text-blue-600', isActive);
                link.classList.toggle('shadow-sm', isActive);
                link.classList.toggle('text-slate-600', !isActive);
                link.setAttribute('aria-current', isActive ? 'page' : 'false');
            });
        }

        setActiveLink();
        window.addEventListener('hashchange', setActiveLink);
    })();
</script>


    <script>
        (() => {
            const nav = document.getElementById('store-navigation');
            if (!nav) return;
            const links = nav.querySelectorAll('[data-nav]');

            function setActiveLink() {
                const hash = window.location.hash;
                let active = 'home';
                if (hash === '#katalog') active = 'katalog';
                else if (hash === '#kategori') active = 'kategori';
                else if (hash) active = '';

                links.forEach((link) => {
                    const isActive = link.dataset.nav === active;
                    link.classList.toggle('bg-white', isActive);
                    link.classList.toggle('text-blue-600', isActive);
                    link.classList.toggle('shadow-sm', isActive);
                    link.classList.toggle('text-slate-600', !isActive);
                    link.setAttribute('aria-current', isActive ? 'page' : 'false');
                });
            }

            setActiveLink();
            window.addEventListener('hashchange', setActiveLink);
        })();
    </script>

    {{-- KONTEN UTAMA --}}

    <main class="mx-auto max-w-[1380px] px-4 pb-10 sm:px-5 lg:px-6">

        {{-- HERO BANNER: FOTO PRODUK DIAMBIL DARI public/images/hero-vape.png --}}

        <section class="relative mt-4 overflow-hidden rounded-2xl bg-[#06102b] text-white sm:mt-5">

            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_78%_48%,rgba(37,99,235,.24),transparent_46%),linear-gradient(110deg,#050b20_0%,#071633_56%,#102b5a_100%)]"></div>

            <div class="relative grid items-center gap-5 px-5 py-7 sm:px-8 sm:py-8 md:min-h-[330px] md:grid-cols-[1.05fr_.95fr] md:gap-3 md:px-10 lg:px-12">

                <div class="relative z-10 max-w-2xl">

                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-blue-300 sm:text-xs">REPUFF PADANG · OFFICIAL STORE</p>

                    <h1 class="mt-3 text-3xl font-black leading-[1.03] tracking-tight sm:text-4xl lg:text-[48px]">

                        VAPE &amp; POD

                        <span class="mt-1 block text-blue-400">PILIHAN UNTUKMU.</span>

                    </h1>

                    <p class="mt-3 max-w-lg text-sm leading-6 text-slate-300 sm:text-base">

                        Jelajahi katalog, cek detail produk, dan lihat harga sebelum membuat pesanan.

                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3">

                        <a href="#katalog" class="inline-flex items-center gap-3 rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-300">

                            Belanja Sekarang <span aria-hidden="true"></span>

                        </a>
                    </div>

                </div>

                <div class="relative mx-auto flex min-h-[180px] w-full max-w-[480px] items-center justify-center md:min-h-[260px]">

                    <div class="absolute h-44 w-44 rounded-full border border-blue-300/20 sm:h-56 sm:w-56"></div>

                    <div class="absolute h-32 w-32 rounded-full border border-blue-300/15 sm:h-44 sm:w-44"></div>

                    @if (file_exists(public_path('images/hero-vape.png')))

                        <img src="{{ asset('images/hero-vape.png') }}"

                             alt="Pilihan produk REPUFF PADANG"

                             class="relative z-10 max-h-[245px] w-full object-contain drop-shadow-[0_18px_30px_rgba(0,0,0,.35)] sm:max-h-[275px]"

                             fetchpriority="high">

                    @else

                        <div class="relative z-10 flex min-h-[170px] w-full max-w-[390px] flex-col items-center justify-center rounded-xl border border-dashed border-blue-200/40 bg-white/[0.04] px-5 py-6 text-center sm:min-h-[210px]">

                            <svg xmlns="http\://www.w3.org/2000/svg" class="h-9 w-9 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">

                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>

                                <circle cx="8.5" cy="8.5" r="1.5"></circle>

                                <path d="m21 15-5-5L5 21"></path>

                            </svg>

                            <p class="mt-3 text-sm font-semibold text-slate-100">Tempat foto produk utama</p>

                            <p class="mt-1 max-w-xs text-xs leading-5 text-slate-400">Simpan gambar produk pilihanmu sebagai <code class="text-blue-200">public/images/hero-vape.png</code>.</p>

                        </div>

                    @endif

                </div>

            </div>

        </section>


{{-- INFORMASI LAYANAN --}}
<section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

    {{-- PRODUK ORIGINAL --}}
    <div class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md sm:p-5">
        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
            <svg class="h-6 w-6" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3 20 7.5v9L12 21l-8-4.5v-9L12 3Z"/>
                <path d="m4.5 7.7 7.5 4.4 7.5-4.4M12 12.1V21"/>
                <path d="m9 5 8 4.5"/>
            </svg>
        </div>

        <div class="min-w-0">
            <strong class="block text-sm font-extrabold text-[#071127]">
                Produk Original
            </strong>
            <span class="mt-1 block text-xs leading-5 text-slate-500">
                Informasi produk jelas
            </span>
        </div>
    </div>

    {{-- PENGIRIMAN --}}
    <div class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md sm:p-5">
        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
            <svg class="h-6 w-6" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h11v11H3z"/>
                <path d="M14 10h4l3 3v4h-7z"/>
                <circle cx="7.5" cy="18" r="2"/>
                <circle cx="17.5" cy="18" r="2"/>
                <path d="M17 10v3h4"/>
            </svg>
        </div>

        <div class="min-w-0">
            <strong class="block text-sm font-extrabold text-[#071127]">
                Pengiriman
            </strong>
            <span class="mt-1 block text-xs leading-5 text-slate-500">
                Informasi saat checkout
            </span>
        </div>
    </div>

    {{-- PEMBAYARAN --}}
    <div class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md sm:p-5">
        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
            <svg class="h-6 w-6" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="M3 10h18"/>
                <path d="M7 15h4"/>
            </svg>
        </div>

        <div class="min-w-0">
            <strong class="block text-sm font-extrabold text-[#071127]">
                Pembayaran
            </strong>
            <span class="mt-1 block text-xs leading-5 text-slate-500">
                Status tercatat di pesanan
            </span>
        </div>
    </div>

    {{-- BANTUAN TOKO --}}
    <div class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md sm:p-5">
        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
            <svg class="h-6 w-6" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 13v-2a8 8 0 0 1 16 0v2"/>
                <path d="M4 13H3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h3v-6H4Z"
                      transform="translate(1 -1)"/>
                <path d="M20 13h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-3v-6h2Z"
                      transform="translate(-1 -1)"/>
                <path d="M9 20h4"/>
            </svg>
        </div>

        <div class="min-w-0">
            <strong class="block text-sm font-extrabold text-[#071127]">
                Bantuan Toko
            </strong>
            <span class="mt-1 block text-xs leading-5 text-slate-500">
                Hubungi kami untuk bantuan
            </span>
        </div>
    </div>

</section>


        {{-- KATEGORI --}}
<section id="kategori" class="border-b border-slate-200 py-5">

    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                Kategori Populer
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Temukan produk berdasarkan kategori.
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="whitespace-nowrap text-sm font-semibold text-blue-600 hover:text-blue-800">
            Semua produk
        </a>
    </div>

    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 sm:gap-3 lg:grid-cols-6">

        {{-- Semua --}}
        <a href="{{ route('home', array_filter(['search' => request('search')])) }}"
           class="group overflow-hidden rounded-xl border bg-white transition
           {{ !request('category_id')
                ? 'border-blue-600 ring-1 ring-blue-600'
                : 'border-slate-200 hover:border-blue-300' }}">

            <div class="flex h-20 items-center justify-center bg-slate-50 sm:h-24">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-7 w-7 text-slate-400 group-hover:text-blue-600"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor"
                     stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                </svg>
            </div>

            <div class="flex h-10 items-center justify-center px-2">
                <span class="truncate text-xs font-bold text-slate-800 sm:text-sm">
                    Semua
                </span>
            </div>
        </a>

        {{-- Kategori --}}
        @foreach ($categories as $category)
            <a href="{{ route('home', array_filter([
                    'category_id' => $category->id,
                    'search' => request('search')
                ])) }}"
               class="group overflow-hidden rounded-xl border bg-white transition
               {{ (string) request('category_id') === (string) $category->id
                    ? 'border-blue-600 ring-1 ring-blue-600'
                    : 'border-slate-200 hover:border-blue-300' }}">

                {{-- Area gambar dengan ukuran seragam --}}
                <div class="flex h-20 items-center justify-center overflow-hidden bg-slate-50 p-2 sm:h-24">
                    @if ($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}"
                             alt="{{ $category->name }}"
                             loading="lazy"
                             class="h-full w-full object-contain transition duration-200 group-hover:scale-105">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-7 w-7 text-slate-300 group-hover:text-blue-500"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 15l-5-5L5 21"/>
                        </svg>
                    @endif
                </div>

                {{-- Nama kategori --}}
                <div class="flex h-10 items-center justify-center border-t border-slate-100 px-2">
                    <span class="truncate text-xs font-bold text-slate-800 sm:text-sm">
                        {{ $category->name }}
                    </span>
                </div>

            </a>
        @endforeach

    </div>
</section>

        {{-- PENCARIAN KATALOG --}}

        <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-3.5 sm:p-4">

            <form method="GET"

                  action="{{ route('home') }}"

                  class="grid grid-cols-1 gap-3 md:grid-cols-[minmax(0,1fr)_auto]">

                @if (request('category_id'))

                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">

                @endif

                <div class="flex min-w-0">

                    <label for="catalog-search" class="sr-only">

                        Cari nama produk, SKU, atau deskripsi

                    </label>

                    <input

                        id="catalog-search"

                        type="search"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Cari nama produk, SKU, atau deskripsi..."

                        class="min-w-0 flex-1 rounded-l-xl border border-r-0 border-slate-300 px-4 py-3 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500"

                    >

                    <button type="submit"

                            class="rounded-r-xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">

                        Cari produk

                    </button>

                </div>

                @if (request()->hasAny(['search', 'category_id']))

                    <a href="{{ route('home') }}"

                       class="rounded-xl border border-slate-300 px-4 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">

                        Reset

                    </a>

                @endif

            </form>

        </section>

        {{-- DAFTAR PRODUK --}}

        <section id="katalog" class="pt-5">

            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">

                <div>

                    <h2 class="text-2xl font-extrabold tracking-tight">Produk Pilihan</h2>

                    <p class="mt-1 text-sm text-slate-500">

                        Harga dan ketersediaan berdasarkan data toko.

                    </p>

                </div>

                @if (request('search'))

                    <p class="text-sm text-slate-500">

                        Hasil untuk:

                        <span class="font-semibold text-slate-800">“{{ request('search') }}”</span>

                    </p>

                @endif

            </div>

            @if ($products->count())

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">

                    @foreach ($products as $product)

                        <article class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-lg hover:shadow-blue-950/5 sm:p-3">

                            <a href="{{ route('store.products.show', $product->slug) }}"

                               class="relative block overflow-hidden rounded-xl border border-slate-100 bg-slate-50 transition hover:border-blue-200">

                                <div class="aspect-square bg-gradient-to-br from-slate-50 to-blue-50/60">

                                    @if ($product->image)

                                        <img

                                            src="{{ asset('storage/' . $product->image) }}"

                                            alt="{{ $product->name }}"

                                            loading="lazy"

                                            class="h-full w-full object-contain p-4 transition duration-300 group-hover:scale-[1.03]"

                                        >

                                    @else

                                        <div class="flex h-full flex-col items-center justify-center gap-2 text-slate-400">

                                            <svg xmlns="http\\\\\\\\://www\\\\\\\\.w3.org/2000/svg"

                                                 width="34" height="34" viewBox="0 0 24 24"

                                                 fill="none" stroke="currentColor" stroke-width="1.3"

                                                 stroke-linecap="round" stroke-linejoin="round"

                                                 aria-hidden="true">

                                                <rect x="3" y="3" width="18" height="18" rx="2"/>

                                                <circle cx="8.5" cy="8.5" r="1.5"/>

                                                <path d="m21 15-5-5L5 21"/>

                                            </svg>

                                            <span class="text-xs">Foto belum tersedia</span>

                                        </div>

                                    @endif

                                    @if ($product->is_featured)

                                        <span class="absolute left-2 top-2 rounded-md bg-blue-600 px-2 py-1 text-[10px] font-bold text-white shadow-sm">

                                            Pilihan toko

                                        </span>

                                    @endif

                                </div>

                            </a>

                            <div class="flex flex-1 flex-col pt-3">

                                <p class="text-xs text-slate-500">

                                    {{ $product->category?->name ?? 'Produk' }}

                                </p>

                                <h3 class="mt-1 min-h-10 line-clamp-2 text-sm font-semibold leading-5 text-slate-900">

                                    {{ $product->name }}

                                </h3>

                                <p class="mt-2 text-base font-extrabold tracking-tight text-slate-950">

                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}

                                </p>

                                @if ($product->stock > 0)

                                    <p class="mt-1 text-xs font-medium text-emerald-700">

                                        <span class="mr-1 inline-block h-2 w-2 rounded-full bg-emerald-600"></span>

                                        Stok: {{ $product->stock }}

                                    </p>

                                @else

                                    <p class="mt-1 text-xs font-medium text-red-600">

                                        Stok habis

                                    </p>

                                @endif

                                <a href="{{ route('store.products.show', $product->slug) }}"

                                   class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2.5 text-sm font-bold text-white transition hover:bg-blue-700">

                                    Lihat detail

                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

                <div class="mt-9">

                    {{ $products->links() }}

                </div>

            @else

                <div class="rounded-xl border border-dashed border-slate-300 px-5 py-16 text-center">

                    <h3 class="font-bold text-slate-900">Produk tidak ditemukan</h3>

                    <p class="mt-2 text-sm text-slate-500">

                        Coba kata pencarian lain atau lihat semua produk.

                    </p>

                    <a href="{{ route('home') }}"

                       class="mt-5 inline-flex rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">

                        Lihat semua produk

                    </a>

                </div>

            @endif

        </section>

    </main>

    {{-- FOOTER --}}

    <footer class="mt-8 border-t border-slate-200 bg-[#07122d] text-white">

        <div class="mx-auto grid max-w-[1380px] gap-6 px-5 py-7 sm:grid-cols-2 lg:grid-cols-3 lg:px-6">

            <div>

                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">

                    <img src="{{ asset('images/logo-repuff.jpeg') }}" alt="Logo REPUFF PADANG" class="h-11 w-11 rounded-full object-cover">

                    <span class="text-base font-black tracking-tight">REPUFF <span class="text-blue-400">PADANG</span></span>

                </a>

                <p class="mt-3 max-w-xs text-sm leading-6 text-slate-300">Cari enaknya, bukan harganya.</p>

            </div>

            <div>

                <h2 class="text-sm font-bold">Lokasi</h2>

                <p class="mt-2 text-sm leading-6 text-slate-300">Padang, Sumatera Barat, Indonesia</p>

                <p class="mt-1 text-xs leading-5 text-slate-400">Alamat lengkap toko dapat ditambahkan setelah alamat operasional ditetapkan.</p>

            </div>

            <div>

                <h2 class="text-sm font-bold">Informasi</h2>

                <p class="mt-2 text-sm leading-6 text-slate-300">Katalog produk, ketersediaan stok, dan harga ditampilkan berdasarkan data toko.</p>

                <p class="mt-2 text-xs leading-5 text-slate-400">Khusus pelanggan dewasa sesuai ketentuan yang berlaku.</p>

            </div>

        </div>

        <div class="border-t border-white/10">

            <div class="mx-auto flex max-w-[1380px] flex-col gap-2 px-5 py-3 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between lg:px-6">

                <span>© {{ date('Y') }} REPUFF PADANG. Hak cipta dilindungi.</span>

                <a href="{{ route('home') }}" class="hover:text-white">Kembali ke atas ↑</a>

            </div>

        </div>

    </footer>

    {{-- POP-UP ATURAN USIA --}}

    <div

        id="age-verification"

        class="fixed inset-0 z-[99999] flex items-center justify-center overflow-y-auto bg-slate-900/40 px-4 py-6 backdrop-blur-sm"

        role="dialog"

        aria-modal="true"

        aria-labelledby="age-title"

    >

        <div class="my-auto w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white text-center shadow-2xl">

            <div class="border-b border-slate-200 px-6 pb-5 pt-7">

                <img

                    src="{{ asset('images/logo-repuff.jpeg') }}"

                    alt="Logo REPUFF PADANG"

                    class="mx-auto mb-4 h-16 w-16 rounded-full border border-slate-200 object-cover"

                >

                <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-600">

                    REPUFF PADANG

                </p>

                <h2 id="age-title" class="mt-3 text-2xl font-extrabold text-slate-900">

                    Aturan Usia Pengunjung

                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">

                    Harap baca ketentuan usia berikut sebelum melanjutkan.

                </p>

            </div>

            <div class="space-y-4 px-6 py-6">

                <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-left">

                    <h3 class="font-bold text-slate-900">

                        Khusus usia 18 tahun ke atas

                    </h3>

                    <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-6 text-slate-700">

                        <li>Anda menyatakan bahwa usia Anda minimal 18 tahun.</li>

                        <li>Jangan melanjutkan jika belum memenuhi batas usia yang berlaku.</li>

                        <li>Konfirmasi ini merupakan pernyataan usia, bukan pemeriksaan identitas resmi.</li>

                    </ul>

                </div>

                <button

                    id="age-confirm"

                    type="button"

                    class="w-full rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"

                >

                    Ya, Saya Berusia 18 Tahun atau Lebih

                </button>

                <button

                    id="age-decline"

                    type="button"

                    class="w-full rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300"

                >

                    Tidak, Saya Belum Berusia 18 Tahun

                </button>

                <p

                    id="age-message"

                    role="alert"

                    aria-live="polite"

                    class="hidden rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-700"

                >

                    Maaf, Anda tidak dapat melanjutkan akses ke toko ini.

                </p>

                <p class="text-xs text-slate-500">

                    CARI ENAKNYA, BUKAN HARGANYA.

                </p>

            </div>

        </div>

    </div>

    {{-- JAVASCRIPT VERIFIKASI USIA --}}

    <script>

        (() => {

            const overlay = document.getElementById('age-verification');

            const confirmButton = document.getElementById('age-confirm');

            const declineButton = document.getElementById('age-decline');

            const message = document.getElementById('age-message');

            if (!overlay || !confirmButton || !declineButton || !message) {

                return;

            }

            const storageKey = 'repuff_age_verified';

            try {

                if (localStorage.getItem(storageKey) === 'yes') {

                    overlay.remove();

                    return;

                }

            } catch (error) {

                // Pop-up tetap berfungsi jika localStorage tidak tersedia.

            }

            document.documentElement.style.overflow = 'hidden';

            confirmButton.addEventListener('click', () => {

                try {

                    localStorage.setItem(storageKey, 'yes');

                } catch (error) {

                    // Konfirmasi tetap berlaku untuk halaman saat ini.

                }

                overlay.remove();

                document.documentElement.style.overflow = '';

            });

            declineButton.addEventListener('click', () => {

                message.classList.remove('hidden');

                confirmButton.disabled = true;

                declineButton.disabled = true;

                confirmButton.classList.add('cursor-not-allowed', 'opacity-50');

                declineButton.classList.add('cursor-not-allowed', 'opacity-50');

            });

        })();

    </script>

    {{-- FLOATING WHATSAPP SERVICE & MANUAL BOOK --}}
    @include('components.store-floating-help')
</body>

</html>
