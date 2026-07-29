{{-- ============================================================
     CTA Banner Component
     Props:
       title:          string
       subtitle:       string (optional)
       primary-label:  string
       primary-href:   string
       secondary-label: string (optional)
       secondary-href:  string (optional)
     ============================================================ --}}
@props([
    'title'          => 'Ready to automate your bookkeeping?',
    'subtitle'       => null,
    'primaryLabel'   => 'Start Now',
    'primaryHref'    => null,
    'primaryClick'   => null,
    'secondaryLabel' => null,
    'secondaryHref'  => null,
    'secondaryClick' => null,
])
<section class="relative overflow-hidden bg-hero-gradient py-20 lg:py-28">

    {{-- Background grid overlay --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-30" aria-hidden="true"></div>

    {{-- Blue glow --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-brand-blue/20 rounded-full blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight">
            {{ $title }}
        </h2>

        @if($subtitle)
            <p class="mt-4 text-lg text-blue-200 max-w-2xl mx-auto">
                {{ $subtitle }}
            </p>
        @endif

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            @if($primaryHref)
                <x-ui.button
                    href="{{ $primaryHref }}"
                    variant="secondary"
                    size="lg"
                >
                    {{ $primaryLabel }}
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5 15L15 5M6.875 5H15V13.125" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </x-ui.button>
            @elseif($primaryClick)
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    :@click="$primaryClick"
                >
                    {{ $primaryLabel }}
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5 15L15 5M6.875 5H15V13.125" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </x-ui.button>
            @endif

            @if($secondaryLabel)
                @if($secondaryHref)
                    <x-ui.button
                        href="{{ $secondaryHref }}"
                        variant="ghost"
                        size="lg"
                        class="text-white hover:text-white hover:bg-white/10"
                    >
                        {{ $secondaryLabel }}
                    </x-ui.button>
                @elseif($secondaryClick)
                    <x-ui.button
                        type="button"
                        variant="ghost"
                        size="lg"
                        :@click="$secondaryClick"
                        class="text-white hover:text-white hover:bg-white/10"
                    >
                        {{ $secondaryLabel }}
                    </x-ui.button>
                @endif
            @endif
        </div>

        {{ $slot }}

    </div>
</section>
