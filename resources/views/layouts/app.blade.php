<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
{{-- AGE VERIFICATION - REPUFF PADANG --}}
@if (!request()->is('admin*'))
    <div id="age-verification"
         class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto bg-slate-950/95 px-4 py-8 backdrop-blur-md">

        <div class="my-auto w-full max-w-md overflow-hidden rounded-3xl border border-white/10 bg-slate-900 text-center shadow-2xl">

            {{-- Header --}}
            <div class="border-b border-white/10 px-6 pb-6 pt-8 sm:px-8">
                <img src="{{ asset('images/logo-repuff.jpeg') }}"
                     alt="Logo REPUFF PADANG"
                     class="mx-auto mb-5 h-20 w-20 rounded-full border-2 border-white/10 object-cover shadow-lg">

                <p class="text-xs font-bold uppercase tracking-[0.3em] text-blue-400">
                    REPUFF PADANG
                </p>

                <h1 class="mt-4 text-3xl font-black tracking-tight text-white">
                    VERIFIKASI USIA
                </h1>

                <p class="mt-3 text-sm leading-6 text-slate-300">
                    Selamat datang di REPUFF PADANG.
                    Sebelum melanjutkan, pastikan Anda telah berusia
                    <span class="font-bold text-white">18 tahun atau lebih.</span>
                </p>
            </div>

            {{-- Content --}}
            <div class="space-y-4 px-6 py-6 sm:px-8">
                <div class="rounded-2xl border border-blue-400/20 bg-blue-400/5 p-4 text-left">
                    <p class="text-sm leading-6 text-slate-300">
                        Dengan memilih Ya, Anda menyatakan bahwa usia Anda
                        memenuhi batas usia yang ditetapkan untuk mengakses
                        toko ini. Jangan melanjutkan jika Anda belum memenuhi
                        batas usia tersebut.
                    </p>
                </div>

                <button type="button"
                        id="age-confirm"
                        class="w-full rounded-xl bg-blue-600 px-5 py-4 text-sm font-bold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-slate-900">
                    Ya, Saya Berusia 18 Tahun atau Lebih
                </button>

                <button type="button"
                        id="age-decline"
                        class="w-full rounded-xl border border-white/15 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5 hover:text-white">
                    Tidak, Saya Belum Berusia 18 Tahun
                </button>

                <p class="pt-2 text-xs leading-5 text-slate-500">
                    Akses hanya diperuntukkan bagi pengunjung yang memenuhi
                    ketentuan usia yang berlaku.
                </p>

                <div id="age-decline-message"
                     role="alert"
                     aria-live="polite"
                     class="hidden rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm leading-6 text-red-200">
                    Maaf, Anda tidak dapat melanjutkan ke website ini.
                </div>
            </div>

            <div class="border-t border-white/10 px-6 py-4">
                <p class="text-xs font-medium tracking-wide text-slate-500">
                    CARI ENAKNYA, BUKAN HARGANYA.
                </p>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const overlay = document.getElementById('age-verification');
            const confirmButton = document.getElementById('age-confirm');
            const declineButton = document.getElementById('age-decline');
            const declineMessage = document.getElementById('age-decline-message');

            if (!overlay) return;

            const storageKey = 'repuff_age_verified';

            // Sembunyikan jika pengunjung sudah mengonfirmasi usia sebelumnya.
            try {
                if (localStorage.getItem(storageKey) === 'yes') {
                    overlay.remove();
                    return;
                }
            } catch (error) {
                // Jika penyimpanan tidak tersedia, verifikasi tetap ditampilkan.
            }

            // Cegah halaman di-scroll saat verifikasi tampil.
            document.documentElement.style.overflow = 'hidden';

            confirmButton.addEventListener('click', () => {
                try {
                    localStorage.setItem(storageKey, 'yes');
                } catch (error) {
                    // Verifikasi hanya berlaku untuk halaman saat ini
                    // jika browser menolak penyimpanan.
                }

                overlay.remove();
                document.documentElement.style.overflow = '';
            });

            declineButton.addEventListener('click', () => {
                declineMessage.classList.remove('hidden');
                confirmButton.disabled = true;
                declineButton.disabled = true;

                confirmButton.classList.add('opacity-40', 'cursor-not-allowed');
                declineButton.classList.add('opacity-40', 'cursor-not-allowed');
            });
        })();
    </script>
@endif
    </body>
</html>
