<x-app-layout>
<x-slot name="header">
    <div class="flex items-center justify-end">
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold
                  text-slate-500 transition hover:text-blue-600">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 19l-7-7 7-7"/>
            </svg>

            Kembali
        </a>
    </div>
</x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi validasi --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v3m0 4h.01M10.3 3.9L1.9 18a2 2 0 001.7 3h16.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-red-800">
                                Kategori belum dapat disimpan
                            </p>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.categories.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    {{-- Form utama --}}
                    <div class="space-y-6 lg:col-span-2">

                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h3 class="text-base font-bold text-slate-900">
                                    Informasi Kategori
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Isi informasi dasar yang akan digunakan pada katalog.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- Nama --}}
                                <div>
                                    <label for="name"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Nama Kategori
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input id="name"
                                           type="text"
                                           name="name"
                                           value="{{ old('name') }}"
                                           required
                                           maxlength="100"
                                           placeholder="Contoh: Mod, Pod, Liquid"
                                           class="w-full rounded-xl border border-slate-300 bg-white
                                                  px-4 py-3 text-sm text-slate-900
                                                  placeholder:text-slate-400
                                                  focus:border-blue-500 focus:outline-none
                                                  focus:ring-4 focus:ring-blue-500/10
                                                  @error('name') border-red-400 @enderror">

                                    @error('name')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-xs text-slate-500">
                                        Gunakan nama yang singkat dan mudah dikenali pelanggan.
                                    </p>
                                </div>

                                {{-- Deskripsi --}}
                                <div>
                                    <label for="description"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Deskripsi
                                        <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>

                                    <textarea id="description"
                                              name="description"
                                              rows="5"
                                              placeholder="Tuliskan keterangan singkat tentang kategori ini..."
                                              class="w-full resize-y rounded-xl border border-slate-300
                                                     bg-white px-4 py-3 text-sm text-slate-900
                                                     placeholder:text-slate-400
                                                     focus:border-blue-500 focus:outline-none
                                                     focus:ring-4 focus:ring-blue-500/10
                                                     @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>

                                    @error('description')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- Gambar kategori --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h3 class="text-base font-bold text-slate-900">
                                    Gambar Kategori
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Gambar digunakan untuk membantu pelanggan mengenali kategori.
                                </p>
                            </div>

                            <div class="p-6">
                                <label for="image"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Pilih Gambar
                                    <span class="font-normal text-slate-400">(Opsional)</span>
                                </label>

                                <div class="rounded-xl border-2 border-dashed border-slate-300
                                            bg-slate-50 p-5 transition hover:border-blue-400">

                                    <div class="flex flex-col items-center text-center">
                                        <div class="mb-3 flex h-12 w-12 items-center justify-center
                                                    rounded-xl bg-blue-50 text-blue-600">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-6 w-6" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor"
                                                 stroke-width="1.7">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5M16 7l-4-4-4 4M12 3v12"/>
                                            </svg>
                                        </div>

                                        <p class="text-sm font-semibold text-slate-800">
                                            Pilih gambar dari perangkat
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                        </p>

                                        <input id="image"
                                               type="file"
                                               name="image"
                                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                               class="mt-4 block w-full max-w-sm text-sm text-slate-600
                                                      file:mr-3 file:rounded-lg file:border-0
                                                      file:bg-slate-900 file:px-4 file:py-2
                                                      file:text-sm file:font-semibold
                                                      file:text-white hover:file:bg-slate-700
                                                      @error('image') text-red-600 @enderror">
                                    </div>

                                    <div id="image-preview-container" class="mt-5 hidden">
                                        <p class="mb-2 text-xs font-semibold uppercase
                                                  tracking-wider text-slate-500">
                                            Pratinjau gambar
                                        </p>
                                        <img id="image-preview"
                                             src=""
                                             alt="Pratinjau gambar kategori"
                                             class="mx-auto max-h-64 w-full rounded-xl
                                                    border border-slate-200 bg-white object-contain">
                                        <button type="button"
                                                id="remove-image"
                                                class="mt-3 text-sm font-semibold text-red-600
                                                       hover:text-red-700">
                                            Hapus gambar pilihan
                                        </button>
                                    </div>
                                </div>

                                @error('image')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </section>
                    </div>

                    {{-- Panel pengaturan --}}
                    <div class="space-y-6">

                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h3 class="text-base font-bold text-slate-900">
                                Pengaturan
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Tentukan status kategori setelah disimpan.
                            </p>

                            <div class="mt-5 rounded-xl border border-slate-200 p-4">
                                <label for="is_active"
                                       class="flex cursor-pointer items-start gap-3">
                                    <input id="is_active"
                                           type="checkbox"
                                           name="is_active"
                                           value="1"
                                           @checked(old('is_active', true))
                                           class="mt-1 h-4 w-4 rounded border-slate-300
                                                  text-blue-600 focus:ring-blue-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">
                                            Kategori aktif
                                        </span>
                                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                                            Kategori aktif dapat ditampilkan pada katalog
                                            sesuai pengaturan toko.
                                        </span>
                                    </span>
                                </label>
                            </div>

                            <div class="mt-5 rounded-xl bg-blue-50 p-4">
                                <div class="flex items-start gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 16v-4m0-4h.01M22 12a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-blue-900">
                                            Informasi
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-blue-800">
                                            Pastikan nama kategori tidak sama dengan kategori
                                            yang sudah terdaftar.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- Tombol aksi --}}
                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h3 class="text-sm font-bold text-slate-900">
                                Simpan Perubahan
                            </h3>
                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Periksa kembali informasi sebelum menyimpan kategori.
                            </p>

                            <div class="mt-5 space-y-3">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center
                                               gap-2 rounded-xl bg-blue-600 px-5 py-3
                                               text-sm font-semibold text-white
                                               transition hover:bg-blue-700
                                               focus:outline-none focus:ring-4
                                               focus:ring-blue-500/20">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Kategori
                                </button>

                                <a href="{{ route('admin.categories.index') }}"
                                   class="inline-flex w-full items-center justify-center
                                          rounded-xl border border-slate-200 bg-white
                                          px-5 py-3 text-sm font-semibold text-slate-700
                                          transition hover:bg-slate-50">
                                    Batal
                                </a>
                            </div>
                        </section>

                    </div>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-xs text-slate-400">
                    REPUFF PADANG &mdash; Manajemen Kategori Produk
                </p>
            </div>

        </div>
    </div>

    {{-- Pratinjau gambar sebelum diunggah --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('image');
            const container = document.getElementById('image-preview-container');
            const preview = document.getElementById('image-preview');
            const removeButton = document.getElementById('remove-image');

            if (!input || !container || !preview || !removeButton) {
                return;
            }

            let previewUrl = null;

            input.addEventListener('change', function () {
                const file = this.files && this.files[0];

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (!file) {
                    preview.removeAttribute('src');
                    container.classList.add('hidden');
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                    this.value = '';
                    container.classList.add('hidden');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2 MB.');
                    this.value = '';
                    container.classList.add('hidden');
                    return;
                }

                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                container.classList.remove('hidden');
            });

            removeButton.addEventListener('click', function () {
                input.value = '';

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                preview.removeAttribute('src');
                container.classList.add('hidden');
            });
        });
    </script>
</x-app-layout>