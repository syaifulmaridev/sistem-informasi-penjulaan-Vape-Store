<x-app-layout>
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

            {{-- STATISTIK --}}
            @php
                $totalOrders = \App\Models\Order::count();

                $pendingOrders = \App\Models\Order::where('status', 'pending')->count();

                $unpaidOrders = \App\Models\Order::where('payment_status', 'unpaid')->count();
            @endphp

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Pesanan
                    </p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                        {{ number_format($totalOrders, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Semua transaksi yang tersimpan
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Menunggu Konfirmasi
                    </p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                        {{ number_format($pendingOrders, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Pesanan berstatus pending
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Belum Dibayar
                    </p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                        {{ number_format($unpaidOrders, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-slate-500">
                        Pembayaran berstatus unpaid
                    </p>
                </div>

            </section>

            {{-- DAFTAR PESANAN --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">
                            Daftar Pesanan
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi pembeli, transaksi, dan status pembayaran.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600">
                        Total hasil:
                        <span class="ml-1 font-bold text-slate-900">
                            {{ number_format($orders->total(), 0, ',', '.') }}
                        </span>
                    </span>
                </div>

                @if ($orders->isEmpty())
                    <div class="px-5 py-16 text-center">
                        <h3 class="font-bold text-slate-900">
                            Belum ada pesanan
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                            Pesanan pelanggan akan muncul di sini setelah checkout berhasil.
                        </p>

                        <a
                            href="{{ route('home') }}"
                            class="mt-5 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                        >
                            Lihat Toko
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1000px] text-left text-sm">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Nomor Pesanan
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Pembeli
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Tanggal
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Total
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Status Pesanan
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Pembayaran
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($orders as $order)
                                    @php
                                        $statusStyle = match ($order->status) {
                                            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                            'processing' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                            'shipped' => 'bg-violet-50 text-violet-700 ring-violet-200',
                                            'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                            'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
                                            default => 'bg-slate-100 text-slate-700 ring-slate-200',
                                        };

                                        $statusLabel = match ($order->status) {
                                            'pending' => 'Menunggu',
                                            'processing' => 'Diproses',
                                            'shipped' => 'Dikirim',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($order->status),
                                        };
                                    @endphp

                                    <tr class="transition hover:bg-slate-50">

                                        {{-- NOMOR PESANAN --}}
                                        <td class="px-5 py-4">
                                            <p class="whitespace-nowrap font-bold text-blue-700">
                                                {{ $order->order_number }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $order->items->sum('quantity') }} unit
                                            </p>
                                        </td>

                                        {{-- PEMBELI --}}
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-slate-900">
                                                {{ $order->recipient_name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $order->phone }}
                                            </p>
                                        </td>

                                        {{-- TANGGAL --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                            {{ $order->created_at->format('d/m/Y') }}
                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $order->created_at->format('H:i') }}
                                            </p>
                                        </td>

                                        {{-- TOTAL --}}
                                        <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-900">
                                            Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                        </td>

                                        {{-- STATUS PESANAN --}}
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $statusStyle }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        {{-- STATUS PEMBAYARAN --}}
                                        <td class="px-5 py-4">
                                            @if ($order->payment_status === 'paid')
                                                <span class="inline-flex whitespace-nowrap rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                                    Lunas
                                                </span>
                                            @elseif ($order->payment_status === 'unpaid')
                                                <span class="inline-flex whitespace-nowrap rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700 ring-1 ring-inset ring-red-200">
                                                    Belum bayar
                                                </span>
                                            @else
                                                <span class="inline-flex whitespace-nowrap rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 ring-1 ring-inset ring-slate-200">
                                                    {{ ucfirst($order->payment_status) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td class="px-5 py-4 text-right">
                                            <a
                                                href="{{ route('admin.orders.show', $order) }}"
                                                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                                            >
                                                Lihat Detail
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    @if ($orders->hasPages())
                        <div class="border-t border-slate-200 px-5 py-4 sm:px-6">
                            {{ $orders->withQueryString()->links() }}
                        </div>
                    @endif
                @endif

            </section>

            {{-- FOOTER --}}
            <footer class="border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG · Admin Panel
            </footer>

        </div>
    </div>
</x-app-layout>