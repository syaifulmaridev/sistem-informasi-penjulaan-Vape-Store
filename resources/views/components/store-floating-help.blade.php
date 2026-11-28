@php
    $whatsappNumber = '6282285130485';
    $whatsappMessage = 'Halo REPUFF PADANG, saya ingin bertanya mengenai produk atau pesanan.';
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber
        . '?text=' . urlencode($whatsappMessage);
@endphp

{{-- FLOATING HELP --}}
<div class="fixed bottom-5 right-3 z-50 flex flex-col items-center gap-3 sm:bottom-6 sm:right-5">

    {{-- MANUAL BOOK --}}
    <a
        href="{{ asset('manual-book-repuff.pdf') }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Buka Manual Book PDF"
        class="group flex w-12 flex-col items-center gap-1 text-slate-600 transition hover:-translate-y-0.5"
    >
        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-blue-100 bg-white shadow-sm transition group-hover:border-blue-300 group-hover:bg-blue-50">
            <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2h8l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/>
                <path d="M14 2v6h5M8 13h8M8 17h6"/>
            </svg>
        </span>
        <span class="text-[10px] font-medium">Manual</span>
    </a>

    {{-- WHATSAPP HELP --}}
    <a
        href="{{ $whatsappUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Hubungi WhatsApp Service"
        class="group flex w-12 flex-col items-center gap-1 text-slate-600 transition hover:-translate-y-0.5"
    >
        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-green-100 bg-white shadow-sm transition group-hover:border-green-300 group-hover:bg-green-50">
            <svg class="h-5 w-5 text-green-600" viewBox="0 0 24 24"
                 fill="currentColor" aria-hidden="true">
                <path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.57 0 .23 5.33.23 11.9c0 2.1.55 4.16 1.62 5.97L.13 24l6.28-1.65a11.9 11.9 0 0 0 5.71 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.51-8.43ZM12.13 21.8a9.9 9.9 0 0 1-5.05-1.39l-.36-.21-3.73.98 1-3.64-.24-.37a9.84 9.84 0 0 1-1.52-5.27c0-5.47 4.45-9.92 9.92-9.92 2.65 0 5.14 1.03 7.02 2.91a9.86 9.86 0 0 1 2.9 7.02c0 5.47-4.45 9.92-9.92 9.92Zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z"/>
            </svg>
        </span>
        <span class="text-[10px] font-medium">Help</span>
    </a>

</div>