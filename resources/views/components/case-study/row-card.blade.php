@props(['caseStudy'])

@php
    $image = $caseStudy->getFeaturedImageUrl(\App\Modules\CaseStudies\Models\CaseStudy::mediaConversionsEnabled() ? 'medium' : '');
    $category = $caseStudy->categories->first();
    $url = route('case-study.show', ['slug' => $caseStudy->slug]);
@endphp

<a href="{{ $url }}" class="group grid grid-cols-1 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-card transition-all duration-300 hover:border-brand-blue/30 hover:shadow-card-hover lg:grid-cols-12">
    <div class="relative min-h-[220px] overflow-hidden bg-[#191f52] sm:min-h-[260px] lg:col-span-4 lg:h-full lg:min-h-0 lg:rounded-l-2xl">
        @if($image)
            <img
                src="{{ $image }}"
                alt=""
                class="absolute inset-0 h-full w-full object-contain object-center"
                width="800"
                height="450"
                loading="lazy"
                decoding="async"
            >
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-[#2e2e80] via-[#191f52] to-[#0d1233]" aria-hidden="true"></div>
        @endif

        @if($category)
            <span class="absolute left-4 top-4 z-10 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-brand-blue shadow-sm">{{ $category->name }}</span>
        @endif
    </div>

    <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-8">
        <div>
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                @if($caseStudy->published_at)
                    <time datetime="{{ $caseStudy->published_at->toDateString() }}">{{ $caseStudy->published_at->format('M j, Y') }}</time>
                    <span aria-hidden="true">•</span>
                @endif
                <span class="inline-flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-green"></span>
                    {{ $caseStudy->readingTimeShortLabel() }}
                </span>
            </div>

            <h3 class="text-xl font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-brand-blue sm:text-2xl">{{ $caseStudy->title }}</h3>

            @if(filled($caseStudy->excerpt))
                <p class="mt-3 text-sm leading-relaxed text-[#334155] sm:text-base">{{ $caseStudy->excerpt }}</p>
            @endif
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-blue text-sm font-bold text-white">{{ $caseStudy->initials() }}</span>
                <span class="truncate text-sm font-semibold text-slate-900">{{ $caseStudy->byline() }}</span>
            </div>
            <span
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#eef0fa] text-brand-blue transition-all group-hover:bg-brand-green group-hover:text-white"
                aria-hidden="true"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </span>
        </div>
    </div>
</a>