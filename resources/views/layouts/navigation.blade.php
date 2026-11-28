<nav x-data="{ open: false, profileOpen: false }"
     class="sticky top-0 z-50 border-b border-slate-200 bg-white">

    <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-[84px] items-center justify-between gap-4">

            {{-- BRAND --}}
            <div class="flex min-w-0 items-center gap-8 lg:gap-10">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex shrink-0 items-center gap-3">

                    {{-- LOGO BULAT + SHADOW --}}
                    <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-950 shadow-md shadow-blue-950/20 ring-2 ring-white">
                        <img
                            src="{{ asset('images/logo-repuff.jpeg') }}"
                            alt="Logo REPUFF PADANG"
                            class="h-full w-full rounded-full object-cover"
                        >
                    </div>

                    {{-- BRAND TEXT --}}
                    <div class="hidden sm:block">
                        <p class="text-base font-extrabold tracking-wide text-slate-950">
                            REPUFF <span class="text-blue-600">PADANG</span>
                        </p>
                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.15em] text-slate-500">
                            Cari Enaknya, Bukan Harganya
                        </p>
                    </div>
                </a>

                {{-- DESKTOP NAVIGATION --}}
                <div class="hidden items-center gap-1 md:flex">

                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="{{ request()->routeIs('admin.products.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Produk
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="{{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Kategori
                    </a>

                    
                    <a href="{{ route('admin.orders.index') }}"
                    class="{{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Pesanan
                    </a>

                    <a href="{{ route('admin.customers.index') }}"
                    class="{{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Pelanggan
                    </a>
                    
<a href="{{ route('admin.sales-reports.index') }}"
   class="{{ request()->routeIs('admin.sales-reports.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
    Laporan Penjualan
</a>


                    <a href="{{ route('admin.activity-logs.index') }}"
                    class="{{ request()->routeIs('admin.activity-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }} rounded-xl px-4 py-3 text-sm font-semibold transition duration-200">
                        Riwayat Aktivitas
                    </a>
                </div>
            </div>

            {{-- ACCOUNT DESKTOP --}}
            <div class="hidden shrink-0 items-center gap-3 sm:flex">

                <div class="hidden text-right lg:block">
                    <p class="max-w-40 truncate text-sm font-bold text-slate-800">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Administrator
                    </p>
                </div>

                <div class="relative">
                    <button
                        type="button"
                        @click="profileOpen = !profileOpen"
                        @keydown.escape.window="profileOpen = false"
                        :aria-expanded="profileOpen"
                        aria-label="Menu akun"
                        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-2 transition hover:border-blue-200 hover:bg-slate-50">

                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>

                        <svg class="h-4 w-4 text-slate-500 transition"
                             :class="{ 'rotate-180': profileOpen }"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    {{-- DROPDOWN AKUN --}}
                    <div
                        x-cloak
                        x-show="profileOpen"
                        @click.outside="profileOpen = false"
                        @keydown.escape.window="profileOpen = false"
                        x-transition.origin.top.right
                        class="absolute right-0 mt-3 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10">

                        <div class="border-b border-slate-100 px-3 py-3">
                            <p class="truncate text-sm font-bold text-slate-900">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="mt-2 flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-blue-50 hover:text-blue-700">
                            Pengaturan Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">
                                Keluar dari Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button
                type="button"
                @click="open = !open"
                @keydown.escape.window="open = false"
                :aria-expanded="open"
                aria-label="Buka atau tutup menu"
                class="flex shrink-0 items-center justify-center rounded-xl border border-slate-200 p-2.5 text-slate-700 transition hover:bg-slate-50 md:hidden">

                <svg x-show="!open"
                     class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-cloak
                     x-show="open"
                     class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- MOBILE NAVIGATION --}}
    <div x-cloak
         x-show="open"
         x-transition
         class="border-t border-slate-200 bg-white px-4 py-4 shadow-lg shadow-slate-900/5 md:hidden">

        <div class="mb-4 flex items-center gap-3 px-2 pb-4">
            <div class="h-11 w-11 shrink-0 overflow-hidden rounded-full border border-slate-200 bg-slate-950 shadow-md">
                <img
                    src="{{ asset('images/logo-repuff.jpg') }}"
                    alt="Logo REPUFF PADANG"
                    class="h-full w-full rounded-full object-cover"
                >
            </div>

            <div class="min-w-0">
                <p class="text-sm font-extrabold text-slate-950">
                    REPUFF <span class="text-blue-600">PADANG</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Panel Administrator
                </p>
            </div>
        </div>

        <div class="space-y-1">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Produk
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="{{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Kategori
            </a>

            
            <a href="{{ route('admin.orders.index') }}"
            class="{{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Pesanan
            </a>
            <a href="{{ route('admin.customers.index') }}"
            class="{{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Pelanggan
            </a>

            
<a href="{{ route('admin.sales-reports.index') }}"
   class="{{ request()->routeIs('admin.sales-reports.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
    Laporan Penjualan
</a>

            <a href="{{ route('admin.activity-logs.index') }}"
            class="{{ request()->routeIs('admin.activity-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }} block rounded-xl px-4 py-3 text-sm font-semibold transition">
                Riwayat Aktivitas
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Pengaturan Profil
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    Keluar dari Akun
                </button>
            </form>

        </div>

        <div class="mt-4 border-t border-slate-100 px-2 pt-4">
            <p class="truncate text-sm font-bold text-slate-800">
                {{ Auth::user()->name }}
            </p>
            <p class="mt-1 truncate text-xs text-slate-500">
                {{ Auth::user()->email }}
            </p>
        </div>
    </div>
</nav>
