
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Atur alamat pengiriman REPUFF PADANG.">
    <meta name="theme-color" content="#071127">
    <title>Alamat Pengiriman | REPUFF PADANG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        #delivery-map {
            width: 100%;
            height: 480px;
            z-index: 0;
            background: #f1f5f9;
        }

        .address-field {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background-color: #fff;
            padding: 0.7rem 0.85rem;
            font: inherit;
            font-size: 0.875rem;
            line-height: 1.5rem;
            color: #0f172a;
            transition: border-color 150ms, box-shadow 150ms;
        }

        .address-field:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .address-field:disabled {
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .address-label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
        }

        @media (max-width: 639px) {
            #delivery-map {
                height: 360px;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    {{-- TOP BAR: DESAIN ASLI --}}
    <div class="bg-[#071127] text-white">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-slate-300 sm:gap-3">
                <svg class="h-4 w-4 shrink-0 text-blue-300"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
                <span>Padang, Sumatera Barat</span>
                <span class="hidden text-slate-600 sm:inline">|</span>
                <span class="hidden sm:inline">Informasi produk dan toko</span>
            </div>

            <div class="flex items-center gap-2 text-[10px] text-slate-300 sm:gap-3 sm:text-xs">
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 font-bold text-blue-300">
                    18+
                </span>
                <span>Khusus usia 18 tahun ke atas</span>
            </div>
        </div>
    </div>

    {{-- NAVBAR: DESAIN ASLI --}}
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}"
               class="flex min-w-0 items-center gap-3">
                <img
                    src="{{ asset('images/logo-repuff.jpeg') }}"
                    alt="Logo REPUFF PADANG"
                    class="h-11 w-11 shrink-0 rounded-full border border-slate-200 object-cover sm:h-12 sm:w-12"
                >

                <div class="min-w-0">
                    <div class="whitespace-nowrap text-base font-extrabold tracking-tight sm:text-lg">
                        REPUFF <span class="text-blue-600">PADANG</span>
                    </div>
                    <p class="mt-0.5 hidden text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:block">
                        CARI ENAKNYA, BUKAN HARGANYA
                    </p>
                </div>
            </a>

            <a href="{{ route('checkout.index') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 sm:px-4 sm:text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5m7 7-7-7 7-7"/>
                </svg>
                <span>Kembali ke checkout</span>
            </a>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-9">

        <div class="mb-6">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-600">
                Pengaturan pengiriman
            </p>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#071127] sm:text-3xl">
                Alamat Pengiriman
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Pilih wilayah, tentukan lokasi rumah pada peta, lalu tambahkan
                detail alamat agar kurir mudah menemukan tujuan.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"
                 role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
                 role="alert">
                <p class="mb-2 font-bold">Periksa kembali data alamat:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="address-form"
              method="POST"
              action="{{ route('customer.address.update') }}">
            @csrf
            @method('PATCH')

            {{--
                Input yang dikirim ke backend menyimpan NAMA wilayah.
                Select di bawah tetap menggunakan KODE wilayah untuk API wilayah.id.
            --}}
            <input type="hidden" id="province" name="province"
                   value="{{ old('province', $customer->province) }}">
            <input type="hidden" id="regency" name="regency"
                   value="{{ old('regency', $customer->regency) }}">
            <input type="hidden" id="district" name="district"
                   value="{{ old('district', $customer->district) }}">
            <input type="hidden" id="village" name="village"
                   value="{{ old('village', $customer->village) }}">

            <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">

                {{-- KOLOM KIRI --}}
                <div class="min-w-0 space-y-4">

                    {{-- DATA PENERIMA --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-4 py-3.5 sm:px-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-sm font-extrabold text-[#071127] sm:text-base">
                                        Data penerima
                                    </h2>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Nama dan nomor telepon.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3.5 p-4 sm:p-5">
                            <div>
                                <label for="recipient_name" class="address-label">
                                    Nama penerima
                                </label>
                                <input id="recipient_name" name="recipient_name"
                                       type="text" required maxlength="255"
                                       autocomplete="name"
                                       value="{{ old('recipient_name', $customer->recipient_name ?? $customer->name) }}"
                                       class="address-field">
                            </div>

                            <div>
                                <label for="phone" class="address-label">
                                    Nomor telepon
                                </label>
                                <input id="phone" name="phone" type="tel"
                                       required maxlength="25" autocomplete="tel"
                                       value="{{ old('phone', $customer->phone) }}"
                                       placeholder="Contoh: 08xxxxxxxxxx"
                                       class="address-field">
                            </div>
                        </div>
                    </section>

                    {{-- PILIH WILAYAH --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-4 py-3.5 sm:px-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-sm font-extrabold text-[#071127] sm:text-base">
                                        Wilayah pengiriman
                                    </h2>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Pilih dari wilayah terbesar ke terkecil.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3.5 p-4 sm:grid-cols-2 sm:p-5">
                            <div>
                                <label for="province-select" class="address-label">Provinsi</label>
                                <select id="province-select" required class="address-field">
                                    <option value="">Memuat provinsi...</option>
                                </select>
                            </div>

                            <div>
                                <label for="regency-select" class="address-label">Kabupaten/Kota</label>
                                <select id="regency-select" required disabled class="address-field">
                                    <option value="">Pilih provinsi dahulu</option>
                                </select>
                            </div>

                            <div>
                                <label for="district-select" class="address-label">Kecamatan</label>
                                <select id="district-select" required disabled class="address-field">
                                    <option value="">Pilih kabupaten/kota dahulu</option>
                                </select>
                            </div>

                            <div>
                                <label for="village-select" class="address-label">Kelurahan/Desa</label>
                                <select id="village-select" required disabled class="address-field">
                                    <option value="">Pilih kecamatan dahulu</option>
                                </select>
                            </div>

                            <p id="region-status"
                               class="text-xs leading-5 text-slate-500 sm:col-span-2"
                               role="status">
                                Memuat data wilayah Indonesia...
                            </p>
                        </div>
                    </section>

                    {{-- CATATAN ALAMAT --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-4 py-3.5 sm:px-5">
                            <h2 class="text-sm font-extrabold text-[#071127] sm:text-base">
                                Detail alamat
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Nomor rumah, nama jalan, atau patokan kurir.
                            </p>
                        </div>

                        <div class="space-y-3.5 p-4 sm:p-5">
                            <div>
                                <label for="address_note" class="address-label">
                                    Catatan alamat
                                </label>
                                <textarea id="address_note" name="address_note"
                                          rows="2" maxlength="1000"
                                          placeholder="Contoh: Jalan Melati No. 12, pagar hitam, dekat masjid."
                                          class="address-field resize-y">{{ old('address_note', $customer->address_note) }}</textarea>
                            </div>

                            <div>
                                <label for="shipping_address" class="address-label">
                                    Ringkasan alamat
                                </label>
                                <textarea id="shipping_address" name="shipping_address"
                                          required readonly maxlength="2000" rows="3"
                                          class="address-field resize-y bg-slate-50"
                                          placeholder="Alamat akan dirangkum dari wilayah dan catatan."
                                >{{ old('shipping_address', $customer->shipping_address) }}</textarea>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- KOLOM KANAN: PETA --}}
                <div class="min-w-0 space-y-4 xl:sticky xl:top-5">

                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3.5 sm:px-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6 9 3l6 3 6-3v15l-6 3-6-3-6 3V6Z"/>
                                        <path d="M9 3v15m6-12v15"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-sm font-extrabold text-[#071127] sm:text-base">
                                        Titik lokasi rumah
                                    </h2>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Klik peta atau geser pin.
                                    </p>
                                </div>
                            </div>

                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700 sm:text-xs">
                                Peta
                            </span>
                        </div>

                        <div class="p-2 sm:p-3">
                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                <div id="delivery-map"></div>
                            </div>
                        </div>

                        <div class="space-y-3 px-4 pb-4 sm:px-5 sm:pb-5">
                            <p id="map-status"
                               class="rounded-lg bg-amber-50 px-3 py-2.5 text-xs leading-5 text-amber-800"
                               role="status">
                                Pilih titik lokasi rumah pada peta sebelum menyimpan alamat.
                            </p>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="latitude" class="address-label">Latitude</label>
                                    <input id="latitude" name="latitude" readonly
                                           value="{{ old('latitude', $customer->latitude) }}"
                                           placeholder="Belum dipilih"
                                           class="address-field bg-slate-50 text-xs">
                                </div>

                                <div>
                                    <label for="longitude" class="address-label">Longitude</label>
                                    <input id="longitude" name="longitude" readonly
                                           value="{{ old('longitude', $customer->longitude) }}"
                                           placeholder="Belum dipilih"
                                           class="address-field bg-slate-50 text-xs">
                                </div>
                            </div>

                            <p class="text-xs leading-5 text-slate-500">
                                Pin membantu menunjukkan lokasi rumah secara tepat.
                                Periksa kembali posisinya sebelum menyimpan.
                            </p>
                        </div>
                    </section>

                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-3.5">
                        <div class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5m0-8h.01"/>
                            </svg>
                            <p class="text-xs leading-5 text-blue-900">
                                Pastikan wilayah sudah benar dan pin berada di rumahmu,
                                bukan hanya di tengah kelurahan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="mt-5 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('checkout.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>

                <button id="save-address" type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                    Simpan Alamat
                </button>
            </div>
        </form>
    </main>

    {{-- FOOTER: DESAIN ASLI --}}
    <footer class="mt-8 border-t border-slate-200 bg-white">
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

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', async () => {
        const form = document.getElementById('address-form');

        // Hidden input: nilai nama wilayah yang dikirim ke Laravel.
        const province = document.getElementById('province');
        const regency = document.getElementById('regency');
        const district = document.getElementById('district');
        const village = document.getElementById('village');

        // Select: tetap menggunakan kode wilayah untuk request API.
        const provinceSelect = document.getElementById('province-select');
        const regencySelect = document.getElementById('regency-select');
        const districtSelect = document.getElementById('district-select');
        const villageSelect = document.getElementById('village-select');

        const regionStatus = document.getElementById('region-status');
        const mapStatus = document.getElementById('map-status');
        const latitude = document.getElementById('latitude');
        const longitude = document.getElementById('longitude');
        const note = document.getElementById('address_note');
        const address = document.getElementById('shipping_address');
        const saveButton = document.getElementById('save-address');

        const oldValues = {
            province: @json(old('province', $customer->province)),
            regency: @json(old('regency', $customer->regency)),
            district: @json(old('district', $customer->district)),
            village: @json(old('village', $customer->village))
        };

        let marker = null;
        let locationSelected = Boolean(latitude.value && longitude.value);

        const regenciesUrl = @json(url('/alamat/wilayah/kabupaten'));
        const districtsUrl = @json(url('/alamat/wilayah/kecamatan'));
        const villagesUrl = @json(url('/alamat/wilayah/kelurahan'));
        const provincesUrl = @json(route('customer.address.provinces'));

        function resetSelect(select, label) {
            select.replaceChildren(new Option(label, ''));
            select.disabled = true;
        }

        function selectedName(select) {
            return select.selectedOptions[0]?.text?.trim() || '';
        }


function syncRegionNames() {
    province.value = provinceSelect.value
        ? selectedName(provinceSelect)
        : '';

    regency.value = regencySelect.value
        ? selectedName(regencySelect)
        : '';

    district.value = districtSelect.value
        ? selectedName(districtSelect)
        : '';

    village.value = villageSelect.value
        ? selectedName(villageSelect)
        : '';

    updateAddress();
}


        function updateAddress() {
            address.value = [
                note.value.trim(),
                selectedName(villageSelect),
                selectedName(districtSelect),
                selectedName(regencySelect),
                selectedName(provinceSelect)
            ].filter(Boolean).join(', ');
        }

        /*
         * selectedValue dapat berupa nama lama atau kode lama.
         * Ini membuat alamat lama tetap bisa dipulihkan setelah revisi.
         */
        async function loadRegions(url, select, placeholder, selectedValue = '') {
            resetSelect(select, 'Memuat data...');

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Gagal mengambil data wilayah (${response.status}).`);
                }

                const result = await response.json();

                if (!Array.isArray(result.data)) {
                    throw new Error('Format data wilayah tidak sesuai.');
                }

                select.replaceChildren(new Option(placeholder, ''));

                result.data.forEach(item => {
                    select.add(new Option(item.name, item.code));
                });

                select.disabled = false;

                if (selectedValue !== null && selectedValue !== undefined && selectedValue !== '') {
                    const old = String(selectedValue).trim().toLowerCase();

                    const option = Array.from(select.options).find(item =>
                        item.text.trim().toLowerCase() === old ||
                        item.value.trim().toLowerCase() === old
                    );

                    if (option) {
                        select.value = option.value;
                    }
                }

                return true;
            } catch (error) {
                resetSelect(select, 'Data gagal dimuat');
                regionStatus.textContent =
                    'Wilayah gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
                console.error('Kesalahan pemuatan wilayah:', error);
                return false;
            }
        }

        provinceSelect.addEventListener('change', async () => {
            resetSelect(regencySelect, 'Pilih kabupaten/kota dahulu');
            resetSelect(districtSelect, 'Pilih kecamatan dahulu');
            resetSelect(villageSelect, 'Pilih kelurahan/desa dahulu');

            syncRegionNames();

            if (provinceSelect.value) {
                await loadRegions(
                    regenciesUrl + '/' + encodeURIComponent(provinceSelect.value),
                    regencySelect,
                    'Pilih kabupaten/kota'
                );
            }

            syncRegionNames();
        });

        regencySelect.addEventListener('change', async () => {
            resetSelect(districtSelect, 'Pilih kecamatan dahulu');
            resetSelect(villageSelect, 'Pilih kelurahan/desa dahulu');

            syncRegionNames();

            if (regencySelect.value) {
                await loadRegions(
                    districtsUrl + '/' + encodeURIComponent(regencySelect.value),
                    districtSelect,
                    'Pilih kecamatan'
                );
            }

            syncRegionNames();
        });

        districtSelect.addEventListener('change', async () => {
            resetSelect(villageSelect, 'Pilih kelurahan/desa dahulu');

            syncRegionNames();

            if (districtSelect.value) {
                await loadRegions(
                    villagesUrl + '/' + encodeURIComponent(districtSelect.value),
                    villageSelect,
                    'Pilih kelurahan/desa'
                );
            }

            syncRegionNames();
        });

        villageSelect.addEventListener('change', syncRegionNames);
        note.addEventListener('input', updateAddress);

        async function restoreRegions() {
            /*
             * Nilai lama di database bisa masih berupa kode.
             * loadRegions mencocokkan kode lama maupun nama wilayah.
             */
            const provinceLoaded = await loadRegions(
                provincesUrl,
                provinceSelect,
                'Pilih provinsi',
                oldValues.province
            );

            if (!provinceLoaded || !provinceSelect.value) {
                regionStatus.textContent =
                    'Pilih ulang wilayah alamat jika pilihan sebelumnya belum muncul.';
                syncRegionNames();
                return;
            }

            const regencyLoaded = await loadRegions(
                regenciesUrl + '/' + encodeURIComponent(provinceSelect.value),
                regencySelect,
                'Pilih kabupaten/kota',
                oldValues.regency
            );

            if (!regencyLoaded || !regencySelect.value) {
                syncRegionNames();
                return;
            }

            const districtLoaded = await loadRegions(
                districtsUrl + '/' + encodeURIComponent(regencySelect.value),
                districtSelect,
                'Pilih kecamatan',
                oldValues.district
            );

            if (!districtLoaded || !districtSelect.value) {
                syncRegionNames();
                return;
            }

            await loadRegions(
                villagesUrl + '/' + encodeURIComponent(districtSelect.value),
                villageSelect,
                'Pilih kelurahan/desa',
                oldValues.village
            );

            syncRegionNames();

            regionStatus.textContent =
                'Pastikan nama wilayah sudah sesuai dengan alamat penerima.';
        }

        // PETA: logika dan tampilannya tetap sama.
        if (typeof L === 'undefined') {
            mapStatus.textContent =
                'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
            saveButton.disabled = true;
            return;
        }

        const initialLat = Number(latitude.value);
        const initialLng = Number(longitude.value);

        const hasCoordinates =
            latitude.value !== '' &&
            longitude.value !== '' &&
            Number.isFinite(initialLat) &&
            Number.isFinite(initialLng);

        const map = L.map('delivery-map').setView(
            hasCoordinates ? [initialLat, initialLng] : [-0.9471, 100.4172],
            hasCoordinates ? 17 : 12
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        function setLocation(lat, lng) {
            latitude.value = Number(lat).toFixed(7);
            longitude.value = Number(lng).toFixed(7);
            locationSelected = true;

            if (!marker) {
                marker = L.marker([lat, lng], {
                    draggable: true
                }).addTo(map);

                marker.on('dragend', () => {
                    const point = marker.getLatLng();
                    setLocation(point.lat, point.lng);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }

            mapStatus.textContent =
                'Lokasi dipilih. Kamu masih bisa menggeser pin agar lebih tepat.';
            mapStatus.className =
                'rounded-lg bg-green-50 px-3 py-2.5 text-xs leading-5 text-green-800';
        }

        map.on('click', event => {
            setLocation(event.latlng.lat, event.latlng.lng);
        });

        if (hasCoordinates) {
            setLocation(initialLat, initialLng);
        }

        setTimeout(() => map.invalidateSize(), 200);

        await restoreRegions();

        form.addEventListener('submit', event => {
            syncRegionNames();

           
form.addEventListener('submit', event => {
    syncRegionNames();

    // Pastikan semua dropdown sudah dipilih.
    if (
        !provinceSelect.value ||
        !regencySelect.value ||
        !districtSelect.value ||
        !villageSelect.value
    ) {
        event.preventDefault();
        regionStatus.textContent =
            'Lengkapi pilihan provinsi, kabupaten/kota, kecamatan, dan kelurahan/desa.';
        regionStatus.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        return;
    }

    // TAMBAHKAN PEMERIKSAAN INI DI SINI.
    const regionValues = [
        province.value,
        regency.value,
        district.value,
        village.value
    ];

    const containsRegionCode = regionValues.some(value =>
        /^\d{2}(?:\.\d{2}){1,3}$/.test(value.trim())
    );

    if (containsRegionCode) {
        event.preventDefault();

        regionStatus.textContent =
            'Nama wilayah belum terbaca dengan benar. Pilih ulang provinsi, kabupaten/kota, kecamatan, dan kelurahan/desa.';

        regionStatus.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        return;
    }

    // Pemeriksaan berikutnya tetap dipertahankan.
    if (
        !province.value ||
        !regency.value ||
        !district.value ||
        !village.value
    ) {
        event.preventDefault();
        regionStatus.textContent =
            'Nama wilayah belum lengkap. Pilih ulang semua wilayah dari dropdown.';
        return;
    }

    if (!locationSelected || !latitude.value || !longitude.value) {
        event.preventDefault();
        mapStatus.textContent =
            'Pilih titik lokasi rumah pada peta sebelum menyimpan alamat.';
        mapStatus.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        return;
    }

    if (!note.value.trim()) {
        event.preventDefault();
        note.setCustomValidity(
            'Tambahkan nama jalan, nomor rumah, atau patokan untuk kurir.'
        );
        note.reportValidity();
        return;
    }

    note.setCustomValidity('');
    saveButton.disabled = true;
    saveButton.textContent = 'Menyimpan alamat...';
});


            if (
                !province.value ||
                !regency.value ||
                !district.value ||
                !village.value
            ) {
                event.preventDefault();
                regionStatus.textContent =
                    'Nama wilayah belum lengkap. Pilih ulang semua wilayah dari dropdown.';
                return;
            }

            if (!locationSelected || !latitude.value || !longitude.value) {
                event.preventDefault();
                mapStatus.textContent =
                    'Pilih titik lokasi rumah pada peta sebelum menyimpan alamat.';
                mapStatus.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                return;
            }

            if (!note.value.trim()) {
                event.preventDefault();
                note.setCustomValidity(
                    'Tambahkan nama jalan, nomor rumah, atau patokan untuk kurir.'
                );
                note.reportValidity();
                return;
            }

            note.setCustomValidity('');
            saveButton.disabled = true;
            saveButton.textContent = 'Menyimpan alamat...';
        });

        note.addEventListener('input', () => note.setCustomValidity(''));
    });
    </script>
</body>
</html>