@php
    $logoUrl = setting('logo_url', '');
    $avifUrl = preg_replace('/\.(png|jpg|jpeg)$/i', '.avif', $logoUrl);
    $webpUrl = preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $logoUrl);
@endphp

<div class="flex items-center gap-2.5 font-bold tracking-tight text-slate-900 dark:text-white text-lg max-h-9 overflow-hidden">
    @if ($logoUrl)
        <picture>
            <source srcset="{{ $avifUrl }}" type="image/avif">
            <source srcset="{{ $webpUrl }}" type="image/webp">
            <img src="{{ $logoUrl }}" alt="{{ setting('site_name', 'LedgerGenie') }}" class="h-9 max-h-9 w-auto max-w-[11rem] object-contain flex-shrink-0" style="height: 2.25rem; max-height: 2.25rem; max-width: 11rem; width: auto; object-fit: contain;" width="176" height="36" decoding="async">
        </picture>
    @else
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#2e2e80] to-[#1f1f58] shadow-md shadow-[#2e2e80]/20 ring-1 ring-white/20 flex-shrink-0">
            <svg class="h-5 w-5 text-[#4caf50]" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-6h6M3.6 9h16.8M3.6 15h16.8" />
            </svg>
        </div>
        <span class="leading-none text-[#2e2e80] dark:text-white font-extrabold text-lg tracking-tight select-none">
            Ledger<span class="text-[#4caf50]">Genie</span>
        </span>
    @endif
</div>
