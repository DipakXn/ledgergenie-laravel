@props([
    'url',
    'label',
    'title',
    'imageUrl' => null,
    'meta' => null,
])

<a
    href="{{ $url }}"
    @click="$store.resourcesMenu.close(); $store.productMenu.close()"
    class="resources-nav-spotlight-card group flex gap-3.5 rounded-xl border border-slate-200/80 bg-white p-3 transition-colors hover:border-brand-blue/30 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue/30"
>
    <span class="relative h-[4.25rem] w-[4.75rem] flex-shrink-0 overflow-hidden rounded-lg bg-[#191f52]">
        @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt=""
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                width="76"
                height="68"
                loading="lazy"
                decoding="async"
            >
        @else
            <span class="block h-full w-full bg-gradient-to-br from-[#2e2e80] via-[#191f52] to-[#0d1233]" aria-hidden="true"></span>
        @endif
    </span>

    <span class="min-w-0 flex-1">
        <span class="mb-1 inline-flex rounded-full bg-brand-blue/8 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-brand-blue">
            {{ $label }}
        </span>
        <span class="block text-sm font-semibold leading-snug text-slate-900 transition-colors group-hover:text-brand-blue line-clamp-2">
            {{ $title }}
        </span>
        @if(filled($meta))
            <span class="mt-1 block text-xs text-slate-500">{{ $meta }}</span>
        @endif
    </span>
</a>