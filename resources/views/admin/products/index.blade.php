<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-end">
            <a href="{{ route('admin.products.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                + Tambah Produk
            </a>
        </div>
    </x-slot>

<div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <span class="font-bold">✓</span>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-bold">Terjadi kesalahan:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- RINGKASAN PRODUK --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Produk</p>
                    <p class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ \App\Models\Product::count() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Produk Aktif</p>
                    <p class="mt-3 text-3xl font-extrabold text-emerald-600">
                        {{ \App\Models\Product::where('is_active', true)->count() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Stok Menipis</p>
                    <p class="mt-3 text-3xl font-extrabold text-amber-600">
                        {{ \App\Models\Product::where('is_active', true)->where('stock', '>', 0)->where('stock', '<=', 5)->count() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Stok Habis</p>
                    <p class="mt-3 text-3xl font-extrabold text-red-600">
                        {{ \App\Models\Product::where('stock', 0)->count() }}
                    </p>
                </div>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4">
                <form method="GET"
                      action="{{ route('admin.products.index') }}"
                      class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">

                    <div class="xl:col-span-2">
                        <label for="search" class="mb-2 block text-xs font-semibold text-slate-600">
                            Nama produk atau SKU
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Contoh: pod, liquid, SKU..."
                            class="w-full rounded-xl border-slate-300 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="category_id" class="mb-2 block text-xs font-semibold text-slate-600">
                            Kategori
                        </label>
                        <select
                            name="category_id"
                            id="category_id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string) request('category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-xs font-semibold text-slate-600">
                            Status
                        </label>
                        <select
                            name="status"
                            id="status"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua status</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Aktif
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="stock" class="mb-2 block text-xs font-semibold text-slate-600">
                            Kondisi stok
                        </label>
                        <select
                            name="stock"
                            id="stock"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua stok</option>
                            <option value="available" @selected(request('stock') === 'available')>
                                Stok tersedia (&gt; 5)
                            </option>
                            <option value="low" @selected(request('stock') === 'low')>
                                Stok menipis (0–5)
                            </option>
                            <option value="empty" @selected(request('stock') === 'empty')>
                                Stok habis
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-5">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Reset
                        </a>
                    </div>
                </form>
            </section>

            {{-- TABEL PRODUK --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">Daftar Produk</h3>
                    </div>

                    <p class="text-sm text-slate-500">
                        Total hasil:
                        <span class="font-bold text-slate-900">
                            {{ $products->total() }}
                        </span>
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Produk</th>
                                <th class="px-5 py-4 font-semibold">SKU</th>
                                <th class="px-5 py-4 font-semibold">Kategori</th>
                                <th class="px-5 py-4 font-semibold">Harga</th>
                                <th class="px-5 py-4 font-semibold">Stok</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($products as $product)
                                <tr class="transition hover:bg-slate-50/80">

                                    {{-- FOTO DAN NAMA --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                                @if ($product->image)
                                                    <img
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        loading="lazy"
                                                        class="h-full w-full object-cover"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >
                                                    <div style="display:none"
                                                         class="h-full w-full items-center justify-center text-[10px] font-medium text-slate-400">
                                                        No Image
                                                    </div>
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-[10px] font-medium text-slate-400">
                                                        No Image
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <p class="max-w-[260px] truncate font-bold text-slate-800">
                                                    {{ $product->name }}
                                                </p>

                                                @if ($product->is_featured)
                                                    <span class="mt-1 inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-[10px] font-bold text-amber-700">
                                                        Produk unggulan
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- SKU --}}
                                    <td class="px-5 py-4">
                                        <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs text-slate-700">
                                            {{ $product->sku }}
                                        </span>
                                    </td>

                                    {{-- KATEGORI --}}
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $product->category?->name ?? '-' }}
                                    </td>

                                    {{-- HARGA --}}
                                    <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-900">
                                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                    </td>

                                    {{-- STOK --}}
                                    <td class="px-5 py-4">
                                        @if ($product->stock == 0)
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                                Habis
                                            </span>
                                        @elseif ($product->stock <= 5)
                                            <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                {{ $product->stock }} unit
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                {{ $product->stock }} unit
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-5 py-4">
                                        @if ($product->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.products.edit', $product) }}"
                                                class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-50">
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.products.destroy', $product) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl">
                                            📦
                                        </div>
                                        <h4 class="mt-4 font-bold text-slate-800">
                                            Produk tidak ditemukan
                                        </h4>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Coba ubah kata pencarian atau reset filter.
                                        </p>
                                        <a href="{{ route('admin.products.index') }}"
                                           class="mt-4 inline-flex rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                            Reset Filter
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($products->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </section>

            <footer class="py-2 text-center text-xs text-slate-400">
                © {{ date('Y') }} REPUFF PADANG · Manajemen Produk
            </footer>

        </div>
    </div>
</x-app-layout>