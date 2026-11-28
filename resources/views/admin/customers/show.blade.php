<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

<div class="flex justify-end">
    <a href="{{ route('admin.customers.index') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-blue-600
              px-5 py-3 text-sm font-semibold text-white
              transition hover:bg-blue-700
              focus:outline-none focus:ring-4 focus:ring-blue-500/20">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-4 w-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor"
             stroke-width="1.8">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
</div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $customer->name }}
                </h3>

                <p class="mt-2 text-sm text-slate-600">
                    {{ $customer->email }}
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Bergabung sejak {{ $customer->created_at?->format('d F Y') ?? '-' }}
                </p>

                <p class="mt-4 text-sm text-slate-600">
                    Total pesanan: {{ $customer->orders->count() }}
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h3 class="font-bold text-slate-900">Riwayat Pesanan</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Nomor Pesanan
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Tanggal
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Total
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($customer->orders as $order)
                                <tr>
                                    <td class="px-5 py-4 text-sm font-semibold text-slate-900">
                                        {{ $order->order_number }}
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-600">
                                        {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-sm font-semibold text-slate-900">
                                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-600">
                                        {{ ucfirst($order->status) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                                        Pelanggan ini belum memiliki pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>