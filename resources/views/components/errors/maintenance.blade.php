@php
    $logoUrl = setting('logo_url', '') ?: setting('logo', '');
    $siteName = setting('site_name', 'LedgerGenie');
@endphp

<section class="maintenance-page flex min-h-screen items-center justify-center px-4 py-12 sm:py-16">
    <div class="maintenance-card w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-card">
        <div class="flex h-1.5 w-full" aria-hidden="true">
            <span class="block w-1/2 bg-brand-blue"></span>
            <span class="block w-1/2 bg-brand-green"></span>
        </div>

        <div class="px-6 pb-8 pt-10 text-center sm:px-10 sm:pb-10 sm:pt-12">
            <div class="mb-6 flex justify-center">
                @if ($logoUrl)
                    <img
                        src="{{ $logoUrl }}"
                        alt="{{ $siteName }}"
                        class="h-12 w-auto max-w-[220px] object-contain sm:h-14"
                        width="220"
                        height="56"
                        decoding="async"
                    >
                @else
                    <div class="flex items-center gap-1 font-display text-2xl font-bold tracking-tight text-brand-blue sm:text-3xl">
                        <span>Ledger</span><span class="text-brand-green">Genie</span>
                    </div>
                @endif
            </div>

            <p class="maintenance-badge mx-auto mb-6 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-blue">
                <span class="h-2 w-2 shrink-0 rounded-full bg-brand-green" aria-hidden="true"></span>
                Scheduled maintenance
            </p>

            <h1 class="mb-4 text-3xl font-extrabold tracking-tight text-brand-blue sm:text-4xl">
                We&rsquo;ll Be Back Soon!
            </h1>

            <p class="mx-auto max-w-md text-base leading-relaxed text-muted sm:text-lg">
                We&rsquo;re performing scheduled maintenance to improve your experience.
                <span class="mt-2 block">We apologize for the inconvenience and will be back shortly.</span>
            </p>

            <div class="maintenance-spinner mx-auto mt-10 sm:mt-12" role="status" aria-label="Maintenance in progress — we are working on it">
                <svg class="maintenance-spinner__svg" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    @foreach (range(0, 11) as $index)
                        @php
                            $angle = deg2rad(($index * 30) - 90);
                            $innerRadius = 11;
                            $outerRadius = 21;
                            $center = 25;
                            $x1 = $center + ($innerRadius * cos($angle));
                            $y1 = $center + ($innerRadius * sin($angle));
                            $x2 = $center + ($outerRadius * cos($angle));
                            $y2 = $center + ($outerRadius * sin($angle));
                            $opacity = max(0.14, 1 - ($index / 11) * 0.86);
                        @endphp
                        <line
                            x1="{{ number_format($x1, 2, '.', '') }}"
                            y1="{{ number_format($y1, 2, '.', '') }}"
                            x2="{{ number_format($x2, 2, '.', '') }}"
                            y2="{{ number_format($y2, 2, '.', '') }}"
                            class="maintenance-spinner__bar"
                            style="--bar-index: {{ $index }}; --bar-opacity: {{ number_format($opacity, 2, '.', '') }};"
                        />
                    @endforeach
                </svg>
            </div>
        </div>
    </div>
</section>