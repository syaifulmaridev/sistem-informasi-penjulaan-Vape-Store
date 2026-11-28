<x-app-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            {{-- Filter Periode dan Tombol PDF --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="font-bold text-slate-900">
                        Filter Periode Laporan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Tentukan tanggal awal dan akhir untuk menampilkan atau mengunduh laporan.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('admin.sales-reports.index') }}"
                      class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto_auto] xl:items-end">

                    <div>
                        <label for="date_from"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Dari tanggal
                        </label>

                        <input id="date_from"
                               type="date"
                               name="date_from"
                               value="{{ $dateFrom }}"
                               max="{{ $dateTo }}"
                               required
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
                               value="{{ $dateTo }}"
                               min="{{ $dateFrom }}"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.sales-reports.pdf', [
                            'date_from' => $dateFrom,
                            'date_to' => $dateTo,
                        ]) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-600 bg-white px-5 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/>
                        </svg>

                        Unduh PDF
                    </a>
                </form>
            </section>

            {{-- Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Pesanan
                    </p>

                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ number_format($totalOrders, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Total pesanan dalam periode
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Pesanan Dibayar
                    </p>

                    <p class="mt-4 text-3xl font-bold text-emerald-600">
                        {{ number_format($totalPaidOrders, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Pesanan dengan pembayaran lunas
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Pembayaran Diterima
                    </p>

                    <p class="mt-4 break-words text-2xl font-bold text-slate-900">
                        Rp{{ number_format((float) $revenue, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Pendapatan dalam periode
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Pesanan Menunggu
                    </p>

                    <p class="mt-4 text-3xl font-bold text-amber-600">
                        {{ number_format($pendingOrders, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Pesanan yang masih menunggu
                    </p>
                </div>

            </section>

            {{-- Tabel Rincian Pesanan --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">
                            Daftar Penjualan
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Rincian transaksi berdasarkan periode yang dipilih.
                        </p>
                    </div>

                    <div class="text-sm text-slate-500">
                        Periode:
                        <span class="font-semibold text-slate-800">
                            {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            –
                            {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-3">
                                    Nomor Pesanan
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Pelanggan
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Tanggal
                                </th>

                                <th class="whitespace-nowrap px-5 py-3 text-right">
                                    Total
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Status Pesanan
                                </th>

                                <th class="whitespace-nowrap px-5 py-3">
                                    Pembayaran
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($orders as $order)
                                <tr class="transition hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $order->recipient_name }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ $order->created_at?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-slate-800">
                                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @php
                                            $orderStatusStyle = match ($order->status) {
                                                'pending' => 'bg-amber-100 text-amber-800',
                                                'processing' => 'bg-blue-100 text-blue-800',
                                                'shipped' => 'bg-violet-100 text-violet-800',
                                                'completed' => 'bg-emerald-100 text-emerald-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                                default => 'bg-slate-100 text-slate-700',
                                            };

                                            $orderStatusLabel = match ($order->status) {
                                                'pending' => 'Menunggu',
                                                'processing' => 'Diproses',
                                                'shipped' => 'Dikirim',
                                                'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                default => ucfirst($order->status),
                                            };
                                        @endphp

                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $orderStatusStyle }}">
                                            {{ $orderStatusLabel }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($order->payment_status === 'paid')
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                                                Lunas
                                            </span>
                                        @elseif ($order->payment_status === 'unpaid')
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                                Belum dibayar
                                            </span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center">
                                        <p class="font-medium text-slate-600">
                                            Tidak ada pesanan.
                                        </p>

                                        <p class="mt-1 text-sm text-slate-400">
                                            Tidak ditemukan transaksi pada periode ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($orders->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $orders->appends(request()->query())->links() }}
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