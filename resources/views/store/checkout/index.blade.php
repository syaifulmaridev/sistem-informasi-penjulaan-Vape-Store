<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Checkout pesanan REPUFF PADANG.">
    <meta name="theme-color" content="#071127">
    <title>Checkout | REPUFF PADANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (config('services.midtrans.client_key'))
        <script
            src="{{ config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>
    @endif
</head>

<body class="min-h-screen bg-white text-slate-900 antialiased">

    {{-- TOP BAR --}}
    <div class="bg-[#071127] text-white">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-slate-300 sm:gap-3">
                <svg class="h-4 w-4 shrink-0 text-blue-300" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>Padang, Sumatera Barat</span>
                <span class="hidden text-slate-600 sm:inline">|</span>
                <span class="hidden sm:inline">Informasi produk dan toko</span>
            </div>

            <div class="flex items-center gap-2 text-[10px] text-slate-300 sm:gap-3 sm:text-xs">
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 font-bold text-blue-300">18+</span>
                <span>Khusus usia 18 tahun ke atas</span>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/logo-repuff.jpeg') }}"
                     alt="Logo REPUFF PADANG"
                     class="h-11 w-11 shrink-0 rounded-full border border-slate-200 object-cover sm:h-12 sm:w-12">

                <div class="min-w-0">
                    <div class="whitespace-nowrap text-base font-extrabold tracking-tight sm:text-lg">
                        REPUFF <span class="text-blue-600">PADANG</span>
                    </div>
                    <p class="mt-0.5 hidden text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:block">
                        CARI ENAKNYA, BUKAN HARGANYA
                    </p>
                </div>
            </a>

            <a href="{{ route('cart.index') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 sm:px-4 sm:text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7"/>
                </svg>
                Kembali ke keranjang
            </a>
        </div>
    </header>

    {{-- CHECKOUT --}}
    <main class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">

        <div id="checkout-message"
             class="mb-6 hidden rounded-2xl border p-4 text-sm"
             role="alert"
             aria-live="polite"></div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <p class="font-bold">Periksa kembali data pesanan:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @php
            $customer = auth()->user();
            $addressComplete = $customer && $customer->hasShippingAddress();
        @endphp

        <form id="checkout-form"
              action="{{ route('checkout.store') }}"
              method="POST">
            @csrf

            {{-- DATA PILIHAN ONGKIR --}}
            <input type="hidden" name="shipping_courier" id="shipping-courier">
            <input type="hidden" name="shipping_service" id="shipping-service">

            {{-- LAYOUT --}}
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-5">

                {{-- KOLOM KIRI --}}
                <div class="min-w-0 space-y-3">

                    {{-- INFORMASI PENERIMA --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-extrabold text-[#071127]">
                                        Informasi penerima
                                    </h2>
                                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                                        Alamat pengiriman dan nomor telepon penerima.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-5 sm:p-6">
                            @if ($addressComplete)
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="min-w-0">
                                            <p class="break-words font-bold text-slate-800">
                                                {{ $customer->recipient_name }}
                                            </p>
                                            <p class="mt-1 text-sm text-slate-600">
                                                {{ $customer->phone }}
                                            </p>
                                            <p class="mt-3 whitespace-pre-line break-words text-sm leading-6 text-slate-600">{{ $customer->shipping_address }}</p>

                                            <p class="mt-2 text-xs leading-5 text-slate-500">
                                                {{ $customer->village }},
                                                {{ $customer->district }},
                                                {{ $customer->regency }},
                                                {{ $customer->province }}
                                            </p>
                                        </div>

                                        <a href="{{ route('customer.address.edit') }}"
                                           class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-blue-600 transition hover:border-blue-200 hover:bg-blue-50">
                                            Ubah alamat
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                    <p class="font-bold text-amber-900">
                                        Alamat pengiriman belum lengkap
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-amber-800">
                                        Lengkapi nama penerima, nomor telepon, dan alamat wilayah sebelum checkout.
                                    </p>

                                    <a href="{{ route('customer.address.edit') }}"
                                       class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
                                        Lengkapi Alamat
                                    </a>
                                </div>
                            @endif
                        </div>
                    </section>

                    {{-- DAFTAR PRODUK --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                        <path d="m3 8 9 5 9-5"/>
                                        <path d="M3 8v9l9 5 9-5V8"/>
                                        <path d="M12 13v9"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-extrabold text-[#071127]">
                                        Daftar produk
                                    </h2>
                                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                                        Periksa kembali produk yang kamu pesan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-2 sm:px-6">
                            @forelse ($items as $item)
                                @php
                                    $product = $item['product'];
                                    $imagePath = $product->image
                                        ? asset('storage/' . ltrim($product->image, '/'))
                                        : null;
                                @endphp

                                <div class="flex items-center gap-3 border-b border-slate-100 py-3 last:border-b-0 sm:gap-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 sm:h-16 sm:w-16">
                                        @if ($imagePath)
                                            <img src="{{ $imagePath }}"
                                                 alt="{{ $product->name }}"
                                                 class="h-full w-full object-contain p-1"
                                                 loading="lazy">
                                        @else
                                            <svg class="h-6 w-6 text-slate-300" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="1.5">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path d="m21 15-5-5L5 21"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="break-words text-sm font-bold text-slate-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-slate-500">
                                            {{ $item['quantity'] }} unit
                                            × Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="shrink-0 text-right text-sm font-bold text-slate-800">
                                        Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <div class="py-8 text-center text-sm text-slate-500">
                                    Belum ada produk di keranjang.
                                    <a href="{{ route('home') }}" class="font-bold text-blue-600 hover:underline">
                                        Pilih produk
                                    </a>
                                </div>
                            @endforelse

                            <div class="flex items-center justify-between gap-3 border-t border-slate-200 py-4">
                                <span class="text-sm font-semibold text-slate-700">
                                    Subtotal produk
                                </span>
                                <span id="checkout-subtotal"
                                      class="text-base font-extrabold text-[#071127]">
                                    Rp{{ number_format((float) $total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- KOLOM KANAN: ONGKIR DAN PEMBAYARAN --}}
                <aside class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:sticky lg:top-6">

                    <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="M3 10h18"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-extrabold text-[#071127]">
                                    Pembayaran
                                </h2>
                                <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                                    Pilih pengiriman sebelum melanjutkan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5 sm:p-6">

                        {{-- PILIHAN ONGKIR --}}
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 7h11v10H3z"/>
                                        <path d="M14 10h4l3 3v4h-7z"/>
                                        <circle cx="7.5" cy="19" r="1.5"/>
                                        <circle cx="17.5" cy="19" r="1.5"/>
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-extrabold text-slate-800">
                                        Ongkos kirim
                                    </p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Pilih kurir dan layanan pengiriman.
                                    </p>
                                </div>
                            </div>

                            <div id="shipping-loading"
                                 class="mt-4 rounded-lg bg-white p-3 text-sm text-blue-700"
                                 role="status">
                                Menghitung pilihan pengiriman...
                            </div>

                            <div id="shipping-error"
                                 class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm leading-5 text-red-700"
                                 role="alert"></div>

                            <label for="shipping-option"
                                   class="mt-4 block text-xs font-bold text-slate-700">
                                Kurir dan layanan
                            </label>

                            <select id="shipping-option"
                                    class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 disabled:cursor-not-allowed disabled:bg-slate-100"
                                    disabled>
                                <option value="">Memuat pilihan kurir...</option>
                            </select>

                            <p id="shipping-detail"
                               class="mt-3 text-xs leading-5 text-slate-600"></p>

                            <button id="shipping-retry"
                                    type="button"
                                    class="mt-3 hidden text-xs font-bold text-blue-700 underline hover:text-blue-900">
                                Hitung ulang ongkir
                            </button>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-blue-200 pt-3">
                                <span class="text-sm text-slate-600">
                                    Biaya pengiriman
                                </span>
                                <strong id="shipping-cost-display"
                                        class="text-right text-sm font-extrabold text-slate-800">
                                    Belum dihitung
                                </strong>
                            </div>
                        </div>

                        {{-- CATATAN PESANAN --}}
                        <div>
                            <label for="checkout-notes"
                                   class="block text-sm font-bold text-slate-700">
                                Catatan pesanan
                                <span class="font-normal text-slate-400">(opsional)</span>
                            </label>
                            <textarea id="checkout-notes"
                                      name="notes"
                                      rows="2"
                                      maxlength="1000"
                                      placeholder="Catatan tambahan untuk pesanan..."
                                      class="mt-2 w-full rounded-xl border border-slate-300 px-3 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('notes') }}</textarea>
                        </div>

                        {{-- RINGKASAN TOTAL --}}
                        <div class="rounded-2xl bg-[#071127] p-5 text-white">
                            <p class="text-sm font-semibold text-slate-300">
                                Total pembayaran
                            </p>

                            <p id="checkout-grand-total"
                               class="mt-3 break-words text-3xl font-black tracking-tight text-blue-400 sm:text-4xl">
                                Rp{{ number_format((float) $total, 0, ',', '.') }}
                            </p>

                            <div class="mt-4 space-y-2 border-t border-white/10 pt-3">
                                <div class="flex items-center justify-between gap-3 text-xs">
                                    <span class="text-slate-300">Subtotal produk</span>
                                    <span id="summary-subtotal">
                                        Rp{{ number_format((float) $total, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 text-xs">
                                    <span class="text-slate-300">Ongkos kirim</span>
                                    <span id="summary-shipping">Belum dihitung</span>
                                </div>
                            </div>

                            <p id="checkout-total-note"
                               class="mt-4 border-t border-white/10 pt-3 text-xs leading-5 text-slate-300">
                                Pilih layanan pengiriman untuk melihat total pembayaran.
                            </p>
                        </div>

                        {{-- TOMBOL CHECKOUT --}}
                        @if (!$addressComplete)
                            <a href="{{ route('customer.address.edit') }}"
                               class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-4 text-center text-sm font-extrabold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                                Lengkapi Alamat Terlebih Dahulu
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <button id="checkout-submit"
                                    type="submit"
                                    disabled
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-4 text-sm font-extrabold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60">
                                <span id="checkout-button-label">Pilih Ongkir Dahulu</span>
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </button>
                        @endif

                        <p class="text-center text-xs leading-5 text-slate-500">
                            Pembayaran akan dibuka melalui Midtrans.
                        </p>
                    </div>
                </aside>
            </div>
        </form>
    </main>

    {{-- FOOTER --}}
    <footer class="mt-10 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1440px] flex-col items-center justify-between gap-2 px-4 py-6 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <a href="{{ route('home') }}"
               class="text-sm font-black tracking-tight text-[#071127]">
                REPUFF <span class="text-blue-600">PADANG</span>
            </a>
            <p class="text-xs text-slate-500">
                © {{ date('Y') }} REPUFF PADANG. CARI ENAKNYA, BUKAN HARGANYA.
            </p>
        </div>
    </footer>

    {{-- CHECKOUT ONGKIR DAN MIDTRANS --}}
    <script>
        (() => {
            const form = document.getElementById('checkout-form');
            const submitButton = document.getElementById('checkout-submit');
            const buttonLabel = document.getElementById('checkout-button-label');
            const messageBox = document.getElementById('checkout-message');

            const shippingSelect = document.getElementById('shipping-option');
            const shippingLoading = document.getElementById('shipping-loading');
            const shippingError = document.getElementById('shipping-error');
            const shippingDetail = document.getElementById('shipping-detail');
            const shippingCostDisplay = document.getElementById('shipping-cost-display');
            const shippingCourier = document.getElementById('shipping-courier');
            const shippingService = document.getElementById('shipping-service');
            const shippingRetry = document.getElementById('shipping-retry');

            const grandTotalDisplay = document.getElementById('checkout-grand-total');
            const summarySubtotal = document.getElementById('summary-subtotal');
            const summaryShipping = document.getElementById('summary-shipping');
            const totalNote = document.getElementById('checkout-total-note');

            if (!form || !messageBox) return;

            const subtotal = Number(@json((float) $total));
            const shippingEndpoint = @json(route('checkout.shipping-options'));
            const csrfToken = form.querySelector('[name="_token"]').value;

            let shippingOptions = [];
            let selectedShipping = null;
            let isSubmitting = false;
            let isLoadingShipping = false;
            let orderCreated = false;
            let paymentUrl = null;

            function formatRupiah(amount) {
                return 'Rp' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(amount);
            }

            function showMessage(message, type = 'error') {
                messageBox.textContent = message;
                messageBox.className = 'mb-6 rounded-2xl border p-4 text-sm';

                messageBox.classList.add(
                    ...(type === 'success'
                        ? ['border-green-200', 'bg-green-50', 'text-green-800']
                        : ['border-red-200', 'bg-red-50', 'text-red-700'])
                );

                messageBox.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }

            function hideMessage() {
                messageBox.textContent = '';
                messageBox.className = 'mb-6 hidden rounded-2xl border p-4 text-sm';
            }

            async function readJson(response) {
                const contentType = response.headers.get('content-type') || '';

                if (!contentType.includes('application/json')) {
                    throw new Error(
                        'Respons server bukan JSON. Periksa route checkout dan log Laravel.'
                    );
                }

                return response.json();
            }

            function clearShippingSelection() {
                selectedShipping = null;
                shippingCourier.value = '';
                shippingService.value = '';
                shippingCostDisplay.textContent = 'Belum dihitung';
                summaryShipping.textContent = 'Belum dihitung';
                shippingDetail.textContent = '';
                grandTotalDisplay.textContent = formatRupiah(subtotal);
                totalNote.textContent =
                    'Pilih layanan pengiriman untuk melihat total pembayaran.';
            }

            function updateCheckoutButton() {
                if (!submitButton || !buttonLabel) return;

                if (isSubmitting) {
                    submitButton.disabled = true;
                    return;
                }

                if (orderCreated && paymentUrl) {
                    submitButton.disabled = false;
                    buttonLabel.textContent = 'Coba pembayaran lagi';
                    return;
                }

                const ready = Boolean(selectedShipping) && !isLoadingShipping;

                submitButton.disabled = !ready;
                buttonLabel.textContent = ready
                    ? 'Bayar Sekarang'
                    : 'Pilih Ongkir Dahulu';
            }

            async function loadShippingOptions() {
                if (!shippingSelect || isLoadingShipping) return;

                isLoadingShipping = true;
                hideMessage();

                shippingLoading.classList.remove('hidden');
                shippingLoading.textContent = 'Menghitung pilihan pengiriman...';
                shippingError.classList.add('hidden');
                shippingRetry.classList.add('hidden');

                shippingSelect.disabled = true;
                shippingSelect.innerHTML =
                    '<option value="">Memuat pilihan kurir...</option>';

                shippingOptions = [];
                clearShippingSelection();
                updateCheckoutButton();

                try {
                    const response = await fetch(shippingEndpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin'
                    });

                    const data = await readJson(response);

                    if (!response.ok) {
                        if (data.redirect_url) {
                            window.location.assign(data.redirect_url);
                            return;
                        }

                        throw new Error(
                            data.message || 'Ongkos kirim gagal dihitung.'
                        );
                    }

                    if (!Array.isArray(data.options) || data.options.length === 0) {
                        throw new Error(
                            'Belum ada layanan pengiriman yang tersedia untuk alamat ini.'
                        );
                    }

                    shippingOptions = data.options;
                    shippingSelect.innerHTML =
                        '<option value="">Pilih kurir dan layanan</option>';

                    shippingOptions.forEach((option, index) => {
                        const element = document.createElement('option');
                        element.value = String(index);

                        element.textContent =
                            `${option.courier_name} - ${option.service} — ${formatRupiah(Number(option.cost))}`;

                        shippingSelect.appendChild(element);
                    });

                    shippingLoading.classList.add('hidden');
                    shippingSelect.disabled = false;

                    if (data.destination) {
                        shippingDetail.textContent =
                            `Tujuan: ${data.destination}. Berat kiriman: ${new Intl.NumberFormat('id-ID').format(Number(data.weight || 0))} gram.`;
                    }
                } catch (error) {
                    shippingLoading.classList.add('hidden');
                    shippingError.textContent =
                        error.message || 'Gagal mengambil pilihan ongkir.';
                    shippingError.classList.remove('hidden');
                    shippingRetry.classList.remove('hidden');

                    shippingSelect.disabled = true;
                    shippingSelect.innerHTML =
                        '<option value="">Ongkir belum tersedia</option>';

                    clearShippingSelection();
                } finally {
                    isLoadingShipping = false;
                    updateCheckoutButton();
                }
            }

            if (shippingSelect) {
                shippingSelect.addEventListener('change', () => {
                    const index = shippingSelect.value;
                    const option = index === ''
                        ? null
                        : shippingOptions[Number(index)];

                    clearShippingSelection();

                    if (
                        !option ||
                        !Number.isFinite(Number(option.cost)) ||
                        Number(option.cost) < 0
                    ) {
                        updateCheckoutButton();
                        return;
                    }

                    selectedShipping = option;
                    shippingCourier.value = option.courier_code;
                    shippingService.value = option.service;

                    const shippingCost = Number(option.cost);

                    shippingCostDisplay.textContent =
                        formatRupiah(shippingCost);

                    summaryShipping.textContent =
                        formatRupiah(shippingCost);

                    grandTotalDisplay.textContent =
                        formatRupiah(subtotal + shippingCost);

                    totalNote.textContent =
                        'Total mencakup subtotal produk dan ongkos kirim terpilih.';

                    shippingDetail.textContent = option.etd
                        ? `Estimasi pengiriman: ${option.etd}`
                        : (option.description || '');

                    updateCheckoutButton();
                });
            }

            if (shippingRetry) {
                shippingRetry.addEventListener('click', () => {
                    loadShippingOptions();
                });
            }

            async function getSnapToken() {
                if (!paymentUrl) {
                    throw new Error('URL pembayaran belum tersedia.');
                }

                const response = await fetch(paymentUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                });

                const data = await readJson(response);

                if (!response.ok || !data.snap_token) {
                    throw new Error(
                        data.message || 'Token pembayaran gagal dibuat.'
                    );
                }

                return data.snap_token;
            }

            function openSnap(token) {
                if (!window.snap || typeof window.snap.pay !== 'function') {
                    throw new Error('Midtrans Snap belum berhasil dimuat.');
                }

                window.snap.pay(token, {
onSuccess: () => {
    window.location.href = @json(route('home'));
},
                    onPending: () => {
                        showMessage(
                            'Pembayaran masih menunggu penyelesaian. Periksa status pesanan.'
                        );

                        if (buttonLabel) {
                            buttonLabel.textContent = 'Lanjutkan pembayaran';
                        }
                    },

                    onError: () => {
                        showMessage(
                            'Pembayaran gagal diproses. Periksa status pesanan sebelum mencoba kembali.'
                        );

                        if (buttonLabel) {
                            buttonLabel.textContent = 'Coba pembayaran lagi';
                        }
                    },

                    onClose: () => {
                        showMessage(
                            'Jendela pembayaran ditutup. Pesanan mungkin masih tercatat. Periksa status pesanan sebelum checkout ulang.'
                        );

                        if (buttonLabel) {
                            buttonLabel.textContent = 'Lanjutkan pembayaran';
                        }
                    }
                });
            }

            if (form && submitButton && buttonLabel) {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    if (isSubmitting) return;

                    if (!orderCreated && !selectedShipping) {
                        showMessage('Pilih kurir dan layanan pengiriman terlebih dahulu.');
                        return;
                    }

                    if (!window.snap || typeof window.snap.pay !== 'function') {
                        showMessage(
                            'Midtrans belum siap. Periksa Client Key dan koneksi internet.'
                        );
                        return;
                    }

                    isSubmitting = true;
                    submitButton.disabled = true;

                    try {
                        let token;

                        if (orderCreated && paymentUrl) {
                            buttonLabel.textContent = 'Membuka pembayaran...';
                            token = await getSnapToken();
                        } else {
                            buttonLabel.textContent = 'Memproses pesanan...';

                            const response = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Content-Type':
                                        'application/x-www-form-urlencoded;charset=UTF-8'
                                },
                                body: new URLSearchParams(
                                    new FormData(form)
                                ).toString(),
                                credentials: 'same-origin'
                            });

                            const data = await readJson(response);

                            if (!response.ok) {
                                if (data.redirect_url) {
                                    window.location.assign(data.redirect_url);
                                    return;
                                }

                                const errors = data.errors
                                    ? Object.values(data.errors).flat().join(' ')
                                    : data.message;

                                throw new Error(
                                    errors || 'Pesanan gagal dibuat.'
                                );
                            }

                            if (!data.payment_url || !data.order_number) {
                                throw new Error(
                                    'Informasi pembayaran tidak lengkap. Periksa status pesanan sebelum mengulang checkout.'
                                );
                            }

                            orderCreated = true;
                            paymentUrl = data.payment_url;

                            token = await getSnapToken();
                        }

                        openSnap(token);
                    } catch (error) {
                        showMessage(
                            error.message || 'Terjadi kesalahan saat checkout.'
                        );

                        buttonLabel.textContent = orderCreated
                            ? 'Coba pembayaran lagi'
                            : 'Bayar Sekarang';
                    } finally {
                        isSubmitting = false;
                        updateCheckoutButton();
                    }
                });
            }

            @if ($addressComplete)
                loadShippingOptions();
            @else
                if (shippingLoading) {
                    shippingLoading.textContent =
                        'Lengkapi alamat untuk menghitung ongkos kirim.';
                }

                if (shippingSelect) {
                    shippingSelect.innerHTML =
                        '<option value="">Alamat belum lengkap</option>';
                }

                if (submitButton) {
                    submitButton.disabled = true;
                }
            @endif
        })();
    </script>

</body>
</html>