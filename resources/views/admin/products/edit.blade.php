<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-end">
            <a href="{{ route('admin.products.index') }}"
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
            {{-- Error validasi --}}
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
                                Periksa kembali data produk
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

            <form action="{{ route('admin.products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                    {{-- Kolom utama --}}
                    <div class="space-y-6 lg:col-span-2">

                        {{-- Informasi produk --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h2 class="text-base font-bold text-slate-900">
                                    Informasi Produk
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Perbarui identitas dan detail produk.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- Nama --}}
                                <div>
                                    <label for="name"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Nama Produk <span class="text-red-500">*</span>
                                    </label>

                                    <input id="name" type="text" name="name"
                                           required maxlength="150"
                                           value="{{ old('name', $product->name) }}"
                                           placeholder="Masukkan nama produk"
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

                                {{-- SKU --}}
                                <div>
                                    <label for="sku"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        SKU <span class="text-red-500">*</span>
                                    </label>

                                    <input id="sku" type="text" name="sku"
                                           required maxlength="100"
                                           value="{{ old('sku', $product->sku) }}"
                                           placeholder="Contoh: RP-MOD-001"
                                           class="w-full rounded-xl border border-slate-300
                                                  bg-white px-4 py-3 text-sm text-slate-900
                                                  placeholder:text-slate-400
                                                  focus:border-blue-500 focus:outline-none
                                                  focus:ring-4 focus:ring-blue-500/10
                                                  @error('sku') border-red-400 @enderror">

                                    @error('sku')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Kategori --}}
                                <div>
                                    <label for="category_id"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Kategori <span class="text-red-500">*</span>
                                    </label>

                                    <select id="category_id" name="category_id" required
                                            class="w-full rounded-xl border border-slate-300
                                                   bg-white px-4 py-3 text-sm text-slate-900
                                                   focus:border-blue-500 focus:outline-none
                                                   focus:ring-4 focus:ring-blue-500/10
                                                   @error('category_id') border-red-400 @enderror">
                                        <option value="">Pilih kategori</option>

                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                @selected(old('category_id', $product->category_id) == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('category_id')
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

                                    <textarea id="description" name="description" rows="5"
                                              placeholder="Tuliskan informasi produk secara jelas..."
                                              class="w-full resize-y rounded-xl border border-slate-300
                                                     bg-white px-4 py-3 text-sm text-slate-900
                                                     placeholder:text-slate-400
                                                     focus:border-blue-500 focus:outline-none
                                                     focus:ring-4 focus:ring-blue-500/10
                                                     @error('description') border-red-400 @enderror">{{ old('description', $product->description) }}</textarea>

                                    @error('description')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- Harga dan stok --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h2 class="text-base font-bold text-slate-900">
                                    Harga dan Persediaan
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Perbarui harga jual dan jumlah stok.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                                <div>
                                    <label for="price"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Harga (Rp) <span class="text-red-500">*</span>
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-slate-300
                                                focus-within:border-blue-500
                                                focus-within:ring-4 focus-within:ring-blue-500/10">
                                        <span class="flex items-center border-r border-slate-200
                                                     bg-slate-50 px-3 text-sm font-semibold text-slate-500">
                                            Rp
                                        </span>

                                        <input id="price" type="number" name="price"
                                               required min="0" max="9999999999.99"
                                               step="0.01"
                                               value="{{ old('price', $product->price) }}"
                                               class="w-full min-w-0 border-0 px-3 py-3 text-sm
                                                      text-slate-900 focus:ring-0
                                                      @error('price') bg-red-50 @enderror">
                                    </div>

                                    @error('price')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="stock"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Stok <span class="text-red-500">*</span>
                                    </label>

                                    <input id="stock" type="number" name="stock"
                                           required min="0" step="1"
                                           value="{{ old('stock', $product->stock) }}"
                                           class="w-full rounded-xl border border-slate-300
                                                  bg-white px-4 py-3 text-sm text-slate-900
                                                  focus:border-blue-500 focus:outline-none
                                                  focus:ring-4 focus:ring-blue-500/10
                                                  @error('stock') border-red-400 @enderror">

                                    @error('stock')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                
<div>
    <label for="weight"
           class="mb-2 block text-sm font-semibold text-slate-700">
        Berat Produk (gram) <span class="text-red-500">*</span>
    </label>

    <div class="flex overflow-hidden rounded-xl border border-slate-300
                focus-within:border-blue-500
                focus-within:ring-4 focus-within:ring-blue-500/10">
        <input id="weight" type="number" name="weight"
               value="{{ old('weight', $product->weight) }}"
               min="1" max="100000" step="1" required
               placeholder="Contoh: 250"
               class="w-full min-w-0 border-0 px-3 py-3 text-sm
                      text-slate-900 focus:ring-0">
        <span class="flex items-center border-l border-slate-200
                     bg-slate-50 px-3 text-sm text-slate-500">
            gram
        </span>
    </div>

    @error('weight')
        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
    @enderror

    <p class="mt-2 text-xs text-slate-500">
        Masukkan berat satu produk, bukan total berat keranjang.
    </p>
</div>


                            </div>
                        </section>

                        {{-- Gambar produk --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200
                                        bg-white shadow-sm">
                            <div class="border-b border-slate-100 px-6 py-5">
                                <h2 class="text-base font-bold text-slate-900">
                                    Gambar Produk
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Gambar lama tetap digunakan jika tidak memilih pengganti.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- Gambar saat ini --}}
                                <div>
                                    <p class="mb-3 text-sm font-semibold text-slate-700">
                                        Gambar Saat Ini
                                    </p>

                                    <div class="flex min-h-44 items-center justify-center
                                                overflow-hidden rounded-xl border border-slate-200
                                                bg-slate-50 p-4">
                                        @if ($product->image)
                                            <img id="current-product-image"
                                                 src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="max-h-64 max-w-full rounded-lg object-contain">
                                        @else
                                            <div class="flex flex-col items-center py-6 text-slate-400">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-10 w-10" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor"
                                                     stroke-width="1.4">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="M3 16l5-5 4 4 4-6 5 7M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                                </svg>
                                                <p class="mt-2 text-sm">Belum ada gambar produk</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Ganti gambar --}}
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

                                            <input id="image" type="file" name="image"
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

                                        {{-- Pratinjau gambar baru --}}
                                        <div id="new-image-container" class="mt-5 hidden">
                                            <p class="mb-2 text-xs font-semibold uppercase
                                                      tracking-wider text-slate-500">
                                                Pratinjau Gambar Baru
                                            </p>

                                            <div class="flex min-h-40 items-center justify-center
                                                        rounded-xl border border-slate-200 bg-white p-4">
                                                <img id="new-image-preview" src=""
                                                     alt="Pratinjau gambar produk baru"
                                                     class="max-h-64 max-w-full object-contain">
                                            </div>

                                            <button type="button" id="remove-new-image"
                                                    class="mt-3 text-sm font-semibold text-red-600
                                                           transition hover:text-red-700">
                                                Batalkan pilihan gambar baru
                                            </button>
                                        </div>
                                    </div>

                                    @error('image')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-xs leading-5 text-slate-500">
                                        Tidak memilih gambar baru berarti gambar saat ini tetap
                                        digunakan, selama controller tidak mengubahnya.
                                    </p>
                                </div>

                            </div>
                        </section>
                    </div>

                    {{-- Panel samping --}}
                    <div class="space-y-6">

                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h2 class="text-base font-bold text-slate-900">
                                Pengaturan Produk
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Tentukan status produk pada katalog.
                            </p>

                            <div class="mt-5 space-y-4">

                                <label for="is_featured"
                                       class="flex cursor-pointer items-start gap-3 rounded-xl
                                              border border-slate-200 p-4 transition hover:bg-slate-50">
                                    <input id="is_featured" type="checkbox"
                                           name="is_featured" value="1"
                                           @checked(old('is_featured', $product->is_featured))
                                           class="mt-1 h-4 w-4 rounded border-slate-300
                                                  text-blue-600 focus:ring-blue-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">
                                            Produk unggulan
                                        </span>
                                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                                            Tandai produk sebagai pilihan unggulan toko.
                                        </span>
                                    </span>
                                </label>

                                <label for="is_active"
                                       class="flex cursor-pointer items-start gap-3 rounded-xl
                                              border border-slate-200 p-4 transition hover:bg-slate-50">
                                    <input id="is_active" type="checkbox"
                                           name="is_active" value="1"
                                           @checked(old('is_active', $product->is_active))
                                           class="mt-1 h-4 w-4 rounded border-slate-300
                                                  text-blue-600 focus:ring-blue-500">

                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">
                                            Produk aktif
                                        </span>
                                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                                            Aktifkan agar produk dapat ditampilkan sesuai aturan
                                            katalog toko.
                                        </span>
                                    </span>
                                </label>

                            </div>
                        </section>

                        {{-- Tombol aksi --}}
                        <section class="rounded-2xl border border-slate-200
                                        bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-bold text-slate-900">
                                Simpan Perubahan
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Pastikan data produk sudah benar sebelum disimpan.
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

                                <a href="{{ route('admin.products.index') }}"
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
                    REPUFF PADANG &mdash; Manajemen Produk
                </p>
            </div>
        </div>
    </div>

    {{-- Pratinjau gambar pengganti --}}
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