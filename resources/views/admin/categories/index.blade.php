<x-app-layout>
    @php
        $kategoriAktif = \App\Models\Category::where('is_active', true)->count();
        $kategoriNonaktif = \App\Models\Category::where('is_active', false)->count();
        $totalProduk = \App\Models\Product::count();
        $totalKategori = \App\Models\Category::count();
    @endphp

    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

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


<div class="flex w-full justify-end">
    <a
        href="{{ route('admin.categories.create') }}"
        class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500"
    >
        + Tambah Kategori
    </a>
</div>


            {{-- STATISTIK --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Kategori</p>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ $totalKategori }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Seluruh kategori terdaftar
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kategori Aktif</p>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ $kategoriAktif }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Kategori yang sedang aktif
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kategori Nonaktif</p>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ $kategoriNonaktif }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Kategori yang dinonaktifkan
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Produk</p>
                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ $totalProduk }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Seluruh produk dalam katalog
                    </p>
                </div>

            </section>

            {{-- PENCARIAN DAN FILTER --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="text-base font-bold text-slate-900">
                        Pencarian dan Filter
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Temukan kategori berdasarkan nama, slug, atau status.
                    </p>
                </div>

                <form
                    method="GET"
                    action="{{ route('admin.categories.index') }}"
                    class="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto]"
                >
                    <div>
                        <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                            Nama kategori atau slug
                        </label>

                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Contoh: pod, liquid..."
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                            Status kategori
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Semua status</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Aktif
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </section>

            {{-- TABEL KATEGORI --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">Daftar Kategori</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Data kategori produk REPUFF PADANG.
                        </p>
                    </div>

                    <p class="text-sm text-slate-500">
                        Total hasil:
                        <span class="font-bold text-slate-900">
                            {{ $categories->total() }}
                        </span>
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-4">Gambar</th>
                                <th class="whitespace-nowrap px-5 py-4">Nama Kategori</th>
                                <th class="whitespace-nowrap px-5 py-4">Slug</th>
                                <th class="whitespace-nowrap px-5 py-4">Jumlah Produk</th>
                                <th class="whitespace-nowrap px-5 py-4">Status</th>
                                <th class="whitespace-nowrap px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($categories as $category)
                                <tr class="transition hover:bg-slate-50">

                                    {{-- GAMBAR --}}
                                    <td class="px-5 py-4">
                                        <div class="flex h-16 w-20 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                            @if ($category->image)
                                                <img
                                                    src="{{ asset('storage/' . $category->image) }}"
                                                    alt="{{ $category->name }}"
                                                    class="h-full w-full object-contain"
                                                    loading="lazy"
                                                >
                                            @else
                                                <span class="text-xs text-slate-400">
                                                    Tanpa gambar
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- NAMA KATEGORI --}}
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">
                                            {{ $category->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            ID kategori: {{ $category->id }}
                                        </p>
                                    </td>

                                    {{-- SLUG --}}
                                    <td class="px-5 py-4">
                                        <code class="rounded-md bg-slate-100 px-2 py-1 text-xs text-slate-700">
                                            {{ $category->slug }}
                                        </code>
                                    </td>

                                    {{-- JUMLAH PRODUK --}}
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 font-semibold text-blue-700">
                                            {{ $category->products_count }}
                                        </span>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-5 py-4">
                                        @if ($category->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a
                                            href="{{ route('admin.categories.edit', $category) }}"
                                            class="font-semibold text-blue-600 transition hover:text-blue-800"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            class="ml-3 inline"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="font-semibold text-red-600 transition hover:text-red-800"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <p class="font-semibold text-slate-800">
                                            Tidak ada kategori ditemukan
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Coba ubah kata pencarian atau tambahkan kategori baru.
                                        </p>

                                        <a
                                            href="{{ route('admin.categories.create') }}"
                                            class="mt-4 inline-flex rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                                        >
                                            + Tambah Kategori
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($categories->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $categories->withQueryString()->links() }}
                    </div>
                @endif

            </section>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG · Admin Panel
            </footer>

        </div>
    </div>
</x-app-layout>