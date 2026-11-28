<x-app-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            {{-- Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Aktivitas
                    </p>

                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ number_format($totalActivities) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Seluruh aktivitas tercatat di sistem
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Aktivitas Pesanan
                    </p>

                    <p class="mt-4 text-3xl font-bold text-blue-600">
                        {{ \App\Models\ActivityLog::where('category', 'order')->count() }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Aktivitas terkait pesanan
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Aktivitas Pembayaran
                    </p>

                    <p class="mt-4 text-3xl font-bold text-emerald-600">
                        {{ \App\Models\ActivityLog::where('category', 'payment')->count() }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Aktivitas terkait pembayaran
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Aktivitas Admin
                    </p>

                    <p class="mt-4 text-3xl font-bold text-violet-600">
                        {{ \App\Models\ActivityLog::where('category', 'admin')->count() }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Aktivitas pengelolaan admin
                    </p>
                </div>

            </section>

            {{-- Filter Aktivitas --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="font-bold text-slate-900">
                        Filter Aktivitas
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Cari aktivitas berdasarkan kata kunci, kategori, atau periode tanggal.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('admin.activity-logs.index') }}"
                      class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                    <div>
                        <label for="search"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Cari aktivitas
                        </label>

                        <input id="search"
                               type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Deskripsi atau aksi..."
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="category"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Kategori
                        </label>

                        <select id="category"
                                name="category"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua kategori</option>

                            <option value="order" @selected(request('category') === 'order')>
                                Pesanan
                            </option>

                            <option value="payment" @selected(request('category') === 'payment')>
                                Pembayaran
                            </option>

                            <option value="product" @selected(request('category') === 'product')>
                                Produk
                            </option>

                            <option value="stock" @selected(request('category') === 'stock')>
                                Stok
                            </option>

                            <option value="admin" @selected(request('category') === 'admin')>
                                Admin
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="date_from"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Dari tanggal
                        </label>

                        <input id="date_from"
                               type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               max="{{ request('date_to') }}"
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="date_to"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Sampai tanggal
                        </label>

                        <input id="date_to"
                               type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               min="{{ request('date_from') }}"
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex flex-wrap items-end gap-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                            Filter
                        </button>

                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Reset
                        </a>
                    </div>

                </form>
            </section>

            {{-- Daftar Aktivitas --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">
                            Daftar Aktivitas
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Riwayat tindakan yang tercatat dalam sistem.
                        </p>
                    </div>

                    <p class="text-sm text-slate-500">
                        Ditampilkan:
                        <span class="font-semibold text-slate-900">
                            {{ $activities->count() }}
                        </span>
                        aktivitas pada halaman ini
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-3">
                                    Waktu
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Kategori
                                </th>

                                <th class="px-5 py-3">
                                    Aktivitas
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Pengguna
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($activities as $activity)
                                <tr class="transition hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        <p class="font-medium text-slate-800">
                                            {{ $activity->created_at->format('d/m/Y') }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $activity->created_at->format('H:i:s') }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @php
                                            $categoryLabels = [
                                                'order' => 'Pesanan',
                                                'payment' => 'Pembayaran',
                                                'product' => 'Produk',
                                                'stock' => 'Stok',
                                                'admin' => 'Admin',
                                            ];

                                            $categoryStyles = [
                                                'order' => 'bg-blue-50 text-blue-700',
                                                'payment' => 'bg-emerald-50 text-emerald-700',
                                                'product' => 'bg-violet-50 text-violet-700',
                                                'stock' => 'bg-amber-50 text-amber-700',
                                                'admin' => 'bg-slate-100 text-slate-700',
                                            ];

                                            $categoryLabel = $categoryLabels[$activity->category]
                                                ?? ucfirst($activity->category);

                                            $categoryStyle = $categoryStyles[$activity->category]
                                                ?? 'bg-slate-100 text-slate-700';
                                        @endphp

                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $categoryStyle }}">
                                            {{ $categoryLabel }}
                                        </span>
                                    </td>

                                    <td class="min-w-64 px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $activity->description }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $activity->action }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ $activity->user?->name ?? 'Sistem / pengguna dihapus' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <p class="font-semibold text-slate-600">
                                            Belum ada aktivitas ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-slate-400">
                                            Aktivitas akan muncul setelah tindakan tercatat.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($activities->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $activities->appends(request()->query())->links() }}
                    </div>
                @endif

            </section>

            {{-- Footer --}}
            <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG · Admin Panel
            </footer>

        </div>
    </div>
</x-app-layout>