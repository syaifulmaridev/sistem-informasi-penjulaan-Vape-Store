<x-app-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            {{-- Statistik Pelanggan --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Pelanggan
                    </p>

                    <p class="mt-4 text-3xl font-bold text-slate-900">
                        {{ number_format($totalCustomers, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Total akun terdaftar
                    </p>
                </div>

            </section>

            {{-- Pencarian Pelanggan --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="font-bold text-slate-900">
                        Cari Pelanggan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Cari akun berdasarkan nama atau alamat email.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('admin.customers.index') }}"
                      class="space-y-4">

                    <div>
                        <label for="search"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Nama atau Email Pelanggan
                        </label>

                        <input id="search"
                               type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Contoh: nama pelanggan atau email..."
                               class="w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                            Cari Pelanggan
                        </button>

                        @if (request()->filled('search'))
                            <a href="{{ route('admin.customers.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>
            </section>

            {{-- Tabel Pelanggan --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">
                            Daftar Pelanggan
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Informasi akun dan aktivitas pesanan pelanggan.
                        </p>
                    </div>

                    <p class="text-sm text-slate-500">
                        Total hasil:
                        <span class="font-bold text-slate-900">
                            {{ number_format($customers->total(), 0, ',', '.') }}
                        </span>
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-5 py-3">
                                    Pelanggan
                                </th>

                                <th scope="col" class="whitespace-nowrap px-5 py-3">
                                    Email
                                </th>

                                <th scope="col" class="whitespace-nowrap px-5 py-3 text-center">
                                    Total Pesanan
                                </th>

                                <th scope="col" class="whitespace-nowrap px-5 py-3">
                                    Terdaftar
                                </th>

                                <th scope="col" class="whitespace-nowrap px-5 py-3 text-right">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($customers as $customer)
                                <tr class="transition hover:bg-slate-50">

                                    {{-- Nama pelanggan --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold uppercase text-blue-700">
                                                {{ \Illuminate\Support\Str::substr($customer->name, 0, 1) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-slate-800">
                                                    {{ $customer->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    ID pelanggan #{{ $customer->id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $customer->email }}
                                    </td>

                                    {{-- Total pesanan --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-semibold text-slate-700">
                                            {{ number_format($customer->orders_count, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    {{-- Tanggal pendaftaran --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ $customer->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a href="{{ route('admin.customers.show', $customer) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-600 transition hover:border-blue-300 hover:bg-blue-50">
                                            Detail

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-3.5 w-3.5"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <p class="font-semibold text-slate-600">
                                            Tidak ada pelanggan ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-slate-400">
                                            Coba gunakan kata kunci pencarian yang berbeda.
                                        </p>

                                        @if (request()->filled('search'))
                                            <a href="{{ route('admin.customers.index') }}"
                                               class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-800">
                                                Tampilkan semua pelanggan
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($customers->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">
                        {{ $customers->withQueryString()->links() }}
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