<x-app-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Banner --}}
            <section class="relative overflow-hidden rounded-2xl bg-slate-950 p-6 text-white shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
                        Selamat datang, {{ auth()->user()->name }}.
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                        Kelola produk, pantau stok, dan proses pesanan
                        REPUFF PADANG melalui satu dashboard.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('admin.products.create') }}"
                           class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500">
                            + Tambah Produk
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                           class="rounded-lg border border-slate-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Kelola Kategori
                        </a>
                    </div>
                </div>

                <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full bg-blue-600 opacity-20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-cyan-400 opacity-10 blur-3xl"></div>

                <div class="absolute bottom-5 right-6 hidden text-7xl font-black tracking-tighter text-white/[0.06] lg:block">
                    RP.
                </div>
            </section>

            {{-- Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Total Produk</p>
                        <span class="rounded-lg bg-blue-50 px-3 py-2 text-blue-700">P</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ \App\Models\Product::count() }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Produk terdaftar di toko</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Kategori</p>
                        <span class="rounded-lg bg-violet-50 px-3 py-2 text-violet-700">K</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ \App\Models\Category::count() }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Kategori tersimpan</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Stok Menipis</p>
                        <span class="rounded-lg bg-amber-50 px-3 py-2 text-amber-700">!</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ \App\Models\Product::where('is_active', true)->where('stock', '<=', 5)->count() }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Produk aktif dengan stok ≤ 5</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Produk Aktif</p>
                        <span class="rounded-lg bg-emerald-50 px-3 py-2 text-emerald-700">✓</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ \App\Models\Product::where('is_active', true)->count() }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">Produk yang ditampilkan aktif</p>
                </div>

            </section>

            {{-- Konten utama --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Produk terbaru --}}
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <h3 class="font-bold text-slate-900">Produk Terbaru</h3>
                            <p class="mt-1 text-xs text-slate-500">Produk yang terakhir ditambahkan</p>
                        </div>

                        <a href="{{ route('admin.products.index') }}"
                           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Lihat semua →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3">Kategori</th>
                                    <th class="px-5 py-3">Harga</th>
                                    <th class="px-5 py-3">Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse (\App\Models\Product::with('category')->latest()->take(5)->get() as $product)
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-slate-800">
                                                {{ $product->name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                SKU: {{ $product->sku }}
                                            </p>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $product->category?->name ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">
                                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="{{ $product->stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }} rounded-full px-2.5 py-1 text-xs font-semibold">
                                                {{ $product->stock }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-12 text-center">
                                            <p class="font-medium text-slate-600">Belum ada produk.</p>
                                            <p class="mt-1 text-sm text-slate-400">Tambahkan produk pertama toko kamu.</p>
                                            <a href="{{ route('admin.products.create') }}"
                                               class="mt-4 inline-block font-semibold text-blue-600">
                                                + Tambah Produk
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Akses cepat --}}
                <aside class="space-y-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900">Akses Cepat</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Menu utama pengelolaan toko.
                        </p>

                        <div class="mt-5 space-y-3">
                            <a href="{{ route('admin.products.index') }}"
                               class="flex items-center justify-between rounded-lg border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                                <div>
                                    <p class="font-semibold text-slate-800">Manajemen Produk</p>
                                    <p class="mt-1 text-xs text-slate-500">Tambah, edit, dan hapus produk</p>
                                </div>
                                <span class="text-lg text-blue-600">→</span>
                            </a>

                            <a href="{{ route('admin.categories.index') }}"
                               class="flex items-center justify-between rounded-lg border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                                <div>
                                    <p class="font-semibold text-slate-800">Kategori Produk</p>
                                    <p class="mt-1 text-xs text-slate-500">Atur pengelompokan produk</p>
                                </div>
                                <span class="text-lg text-blue-600">→</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                        <p class="text-sm font-bold text-blue-950">Catatan Pengelolaan</p>
                        <p class="mt-2 text-sm leading-6 text-blue-900">
                            Periksa stok secara berkala dan pastikan informasi
                            produk selalu sesuai dengan kondisi barang.
                        </p>
                    </div>
                </aside>

            </section>

            <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG · Admin Panel
            </footer>

        </div>
    </div>
</x-app-layout>