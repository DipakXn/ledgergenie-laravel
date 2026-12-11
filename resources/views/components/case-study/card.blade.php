@props(['caseStudy'])

@php
    $image = $caseStudy->getFeaturedImageUrl(\App\Modules\CaseStudies\Models\CaseStudy::mediaConversionsEnabled() ? 'medium' : '');
    $category = $caseStudy->categories->first();
    $url = route('case-study.show', ['slug' => $caseStudy->slug]);
@endphp

<a href="{{ $url }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-card transition-all duration-300 hover:border-brand-blue/40 hover:shadow-card-hover">
    <div class="relative aspect-video w-full overflow-hidden bg-[#191f52]">
        @if($image)
            <img
                src="{{ $image }}"
                alt=""
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                width="800"
                height="450"
                loading="lazy"
                decoding="async"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0a0e29]/45 via-transparent to-transparent"></div>
        @else
            <div class="h-full w-full bg-gradient-to-br from-[#2e2e80] via-[#191f52] to-[#0d1233]" aria-hidden="true"></div>
        @endif

        @if($category)
            <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-brand-blue shadow-sm">{{ $category->name }}</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <div class="mb-2.5 flex items-center gap-2 text-xs font-medium text-slate-500">
            @if($caseStudy->published_at)
                <time datetime="{{ $caseStudy->published_at->toDateString() }}">{{ $caseStudy->published_at->format('M j, Y') }}</time>
                <span aria-hidden="true">•</span>
            @endif
            <span class="inline-flex items-center gap-1">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-green"></span>
                {{ $caseStudy->readingTimeShortLabel() }}
            </span>
        </div>

        <h3 class="line-clamp-2 text-lg font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-brand-blue">{{ $caseStudy->title }}</h3>

        @if(filled($caseStudy->excerpt))
            <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-[#334155]">{{ $caseStudy->excerpt }}</p>
        @endif
    </div>

    <div class="mt-auto flex items-center justify-between border-t border-slate-100 bg-[#f8fafc]/70 px-6 py-4">
        <div class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-blue text-xs font-bold text-white">{{ $caseStudy->initials() }}</span>
            <span class="truncate text-xs font-semibold text-slate-900">{{ $caseStudy->byline() }}</span>
        </div>
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-brand-blue transition-all group-hover:border-brand-green group-hover:bg-brand-green group-hover:text-white" aria-hidden="true">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </span>
    </div>
</a>