<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-end">
            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold
                      text-slate-500 transition hover:text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Judul halaman --}}
            <div class="mb-8">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">
                    REPUFF PADANG / KATALOG
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                    Edit Kategori
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi dan gambar kategori produk.
                </p>
            </div>

            {{-- Pesan validasi --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v3m0 4h.01M10.3 3.9L1.9 18a2 2 0 001.7 3h16.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-red-800">
                                Periksa kembali data kategori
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
                  action="{{ route('admin.categories.update', $category) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    {{-- Informasi kategori --}}
                    <div class="space-y-6 lg:col-span-2">

                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h2 class="text-base font-bold text-slate-900">
                                    Informasi Kategori
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Ubah nama atau deskripsi kategori di bawah ini.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- Nama kategori --}}
                                <div>
                                    <label for="name"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Nama Kategori
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input id="name"
                                           type="text"
                                           name="name"
                                           value="{{ old('name', $category->name) }}"
                                           required
                                           maxlength="100"
                                           placeholder="Contoh: Mod, Pod, Liquid"
                                           class="w-full rounded-xl border border-slate-300
                                                  bg-white px-4 py-3 text-sm text-slate-900
                                                  placeholder:text-slate-400
                                                  focus:border-blue-500 focus:outline-none
                                                  focus:ring-4 focus:ring-blue-500/10
                                                  @error('name') border-red-400 @enderror">

                                    @error('name')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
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
                                              placeholder="Tuliskan deskripsi singkat kategori..."
                                              class="w-full resize-y rounded-xl border border-slate-300
                                                     bg-white px-4 py-3 text-sm text-slate-900
                                                     placeholder:text-slate-400
                                                     focus:border-blue-500 focus:outline-none
                                                     focus:ring-4 focus:ring-blue-500/10
                                                     @error('description') border-red-400 @enderror">{{ old('description', $category->description) }}</textarea>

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
                                <h2 class="text-base font-bold text-slate-900">
                                    Gambar Kategori
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Gambar saat ini tetap digunakan jika tidak memilih gambar baru.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- Gambar tersimpan --}}
                                <div>
                                    <p class="mb-3 text-sm font-semibold text-slate-700">
                                        Gambar Saat Ini
                                    </p>

                                    <div class="flex min-h-44 items-center justify-center
                                                overflow-hidden rounded-xl border border-slate-200
                                                bg-slate-50 p-4">
                                        @if ($category->image)
                                            <img id="current-category-image"
                                                 src="{{ asset('storage/' . $category->image) }}"
                                                 alt="{{ $category->name }}"
                                                 class="max-h-64 max-w-full rounded-lg object-contain">
                                        @else
                                            <div id="current-image-placeholder"
                                                 class="flex flex-col items-center py-6 text-slate-400">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-10 w-10" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor"
                                                     stroke-width="1.4">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M3 16l5-5 4 4 4-6 5 7M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                                </svg>
                                                <p class="mt-2 text-sm">Belum ada gambar</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Upload gambar baru --}}
                                <div>
                                    <label for="image"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Ganti Gambar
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
                                                          d="M12 16V4m0 0L7 9m5-5l5 5M4 16v4h16v-4"/>
                                                </svg>
                                            </div>

                                            <p class="text-sm font-semibold text-slate-800">
                                                Pilih gambar pengganti
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                            </p>

                                            <input id="image"
                                                   type="file"
                                                   name="image"
                                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                   class="mt-4 block w-full max-w-sm text-sm
                                                          text-slate-600 file:mr-3
                                                          file:rounded-lg file:border-0
                                                          file:bg-slate-900 file:px-4
                                                          file:py-2 file:text-sm
                                                          file:font-semibold file:text-white
                                                          hover:file:bg-slate-700
                                                          @error('image') text-red-600 @enderror">
                                        </div>

                                        {{-- Preview gambar baru --}}
                                        <div id="new-image-container" class="mt-5 hidden">
                                            <p class="mb-2 text-xs font-semibold uppercase
                                                      tracking-wider text-slate-500">
                                                Pratinjau Gambar Baru
                                            </p>

                                            <img id="new-image-preview"
                                                 src=""
                                                 alt="Pratinjau gambar kategori baru"
                                                 class="mx-auto max-h-64 w-full rounded-xl
                                                        border border-slate-200 bg-white object-contain">

                                            <button type="button"
                                                    id="remove-new-image"
                                                    class="mt-3 text-sm font-semibold
                                                           text-red-600 transition
                                                           hover:text-red-700">
                                                Batalkan pilihan gambar baru
                                            </button>
                                        </div>
                                    </div>

                                    @error('image')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-xs leading-5 text-slate-500">
                                        Jika tidak memilih gambar baru, gambar yang tersimpan
                                        tidak akan diganti.
                                    </p>
                                </div>

                            </div>
                        </section>
                    </div>

                    {{-- Panel pengaturan --}}
                    <div class="space-y-6">

                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h2 class="text-base font-bold text-slate-900">
                                Status Kategori
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Atur apakah kategori ini aktif.
                            </p>

                            <div class="mt-5 rounded-xl border border-slate-200 p-4">
                                <label for="is_active"
                                       class="flex cursor-pointer items-start gap-3">
                                    <input id="is_active"
                                           type="checkbox"
                                           name="is_active"
                                           value="1"
                                           @checked(old('is_active', $category->is_active))
                                           class="mt-1 h-4 w-4 rounded border-slate-300
                                                  text-blue-600 focus:ring-blue-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">
                                            Kategori aktif
                                        </span>
                                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                                            Status ini mengikuti pengaturan tampilan kategori
                                            pada katalog toko.
                                        </span>
                                    </span>
                                </label>
                            </div>

                            <div class="mt-5 rounded-xl bg-blue-50 p-4">
                                <p class="text-sm font-semibold text-blue-900">
                                    Informasi
                                </p>
                                <p class="mt-1 text-xs leading-5 text-blue-800">
                                    Pastikan perubahan nama dan gambar sudah sesuai sebelum
                                    menyimpan.
                                </p>
                            </div>
                        </section>

                        {{-- Tombol aksi --}}
                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-bold text-slate-900">
                                Simpan Perubahan
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Perubahan akan diterapkan setelah formulir berhasil disimpan.
                            </p>

                            <div class="mt-5 space-y-3">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center
                                               gap-2 rounded-xl bg-blue-600 px-5 py-3
                                               text-sm font-semibold text-white transition
                                               hover:bg-blue-700 focus:outline-none
                                               focus:ring-4 focus:ring-blue-500/20">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Perubahan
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

    {{-- Pratinjau gambar baru --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('image');
            const container = document.getElementById('new-image-container');
            const preview = document.getElementById('new-image-preview');
            const removeButton = document.getElementById('remove-new-image');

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