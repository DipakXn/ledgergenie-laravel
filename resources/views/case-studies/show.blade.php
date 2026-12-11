@extends('layouts.app')

@section('content')
    @php
        $pageStyle = \App\Support\Content\ContentBlocks::pageStyle($caseStudy->additional_css);
        $pageScript = \App\Support\Content\ContentBlocks::pageScript($caseStudy->additional_js);
        $document = \App\Support\Content\ContentDocument::from($caseStudy->content);
        $image = $caseStudy->getFeaturedImageUrl();
        $category = $caseStudy->categories->first();
    @endphp
    @if($pageStyle !== '')
        @push('head')
            <style>{!! $pageStyle !!}</style>
        @endpush
    @endif
    @if($pageScript !== '')
        @push('scripts')
            <script>{!! $pageScript !!}</script>
        @endpush
    @endif

    @if($isPreview)
        <div @class([
            'border-b border-amber-200 bg-amber-50 text-amber-900',
            'lg-blog-preview--with-admin-toolbar' => $showFrontendAdminToolbar ?? false,
            'pt-20 lg:pt-24' => ! ($showFrontendAdminToolbar ?? false),
        ])>
            <x-ui.container size="xl" class="py-3 text-sm font-medium">
                Preview. This case study is not public until it is published.
            </x-ui.container>
        </div>
    @endif

    <section @class([
        'relative overflow-hidden border-b border-white/10 bg-gradient-to-br from-[#070b24] via-[#0e1438] to-[#1b2259] pb-6 text-white lg:pb-8',
        'pt-6' => $isPreview,
        'pt-8 lg:pt-10' => ! $isPreview,
    ])>
        <div class="pointer-events-none absolute -top-28 right-0 h-[420px] w-[420px] rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute right-16 top-12 h-4 w-4 rounded-full bg-brand-green/30"></div>

        <x-ui.container size="xl" class="relative z-10">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-300 sm:text-sm">
                    <a href="{{ route('home') }}" class="font-medium transition-colors hover:text-white">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('case-studies.index') }}" class="font-medium transition-colors hover:text-white">Case Studies</a>
                    @if($category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('case-studies.index', ['category' => $category->slug]) }}" class="font-semibold text-white">{{ $category->name }}</a>
                    @endif
                </nav>

                <a href="{{ route('case-studies.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white transition-all hover:bg-white/15">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    <span>Back to All Case Studies</span>
                </a>
            </div>

            <div class="max-w-4xl">
                <div class="mb-4 flex flex-wrap items-center gap-3">
                    @foreach($caseStudy->categories as $caseStudyCategory)
                        <a href="{{ route('case-studies.index', ['category' => $caseStudyCategory->slug]) }}" class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-slate-100">
                            {{ $caseStudyCategory->name }}
                        </a>
                    @endforeach
                    @if($caseStudy->published_at)
                        <time class="text-xs font-medium text-slate-300 sm:text-sm" datetime="{{ $caseStudy->published_at->toIso8601String() }}">{{ $caseStudy->published_at->format('F j, Y') }}</time>
                        <span class="text-slate-500" aria-hidden="true">•</span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-300 sm:text-sm">
                        <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                        {{ $caseStudy->readingTimeShortLabel() }}
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold leading-[1.16] tracking-tight text-white sm:text-4xl lg:text-[42px]">
                    {{ $caseStudy->title }}
                </h1>

                @if(filled($caseStudy->excerpt))
                    <p class="mt-4 text-base leading-relaxed text-slate-300 sm:text-lg">{{ $caseStudy->excerpt }}</p>
                @endif

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-4">
                    <div class="flex items-center gap-3.5">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-blue text-base font-bold text-white ring-4 ring-white/10">{{ $caseStudy->initials() }}</span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-white sm:text-base">{{ $caseStudy->byline() }}</p>
                                <span class="rounded-full bg-[#eaf7eb] px-2 py-0.5 text-[11px] font-semibold text-[#3d9441]">Verified Author</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2" x-data="{ copied: false }">
                        <span class="mr-1 text-xs font-medium text-slate-300">Share:</span>
                        <button
                            type="button"
                            title="Copy link"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white"
                            @click="navigator.clipboard.writeText(@js($shareUrl)); copied = true; setTimeout(() => copied = false, 2000)"
                            :aria-label="copied ? 'Link copied' : 'Copy link'"
                        >
                            <svg x-show="!copied" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                            <svg x-cloak x-show="copied" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </button>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" title="Share on LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-xs font-bold text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white">in</a>
                        <a href="https://twitter.com/intent/tweet?url={{ rawurlencode($shareUrl) }}&text={{ rawurlencode($caseStudy->title) }}" target="_blank" rel="noopener noreferrer" title="Share on X" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-xs font-bold text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white">𝕏</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" title="Share on Facebook" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.5 8.5V6.8c0-.7.5-1 1.2-1H17V3h-2.2C12.2 3 11 4.5 11 6.6v1.9H9v2.7h2V21h3v-9.8h2.4l.4-2.7h-2.8z"/></svg>
                        </a>
                        <a href="https://www.reddit.com/submit?url={{ rawurlencode($shareUrl) }}&title={{ rawurlencode($caseStudy->title) }}" target="_blank" rel="noopener noreferrer" title="Share on Reddit" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.5 3.2a1.4 1.4 0 1 0 1.3 2.2l2.2.5a1.5 1.5 0 1 0 .2-1.1l-2.4-.5a1.4 1.4 0 0 0-1.3-1.1zM12 7.2c-3.6 0-6.6 1.3-7.3 3.1a2 2 0 1 0-1.3 3.6c.1 2.8 3.8 5.1 8.6 5.1s8.5-2.3 8.6-5.1a2 2 0 1 0-1.3-3.6c-.7-1.8-3.7-3.1-7.3-3.1zm-3.2 4.3a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4zm6.6 0a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4zm-5.8 3.4a.6.6 0 0 1 .8.2c.4.6 1.2.9 2.1.9s1.7-.3 2.1-.9a.6.6 0 0 1 1 .6c-.6.9-1.8 1.4-3.1 1.4s-2.5-.5-3.1-1.4a.6.6 0 0 1 .2-.8z"/></svg>
                        </a>
                        <a href="https://www.pinterest.com/pin/create/button/?url={{ rawurlencode($shareUrl) }}&description={{ rawurlencode($caseStudy->title) }}@if(filled($image))&media={{ rawurlencode(str_starts_with($image, 'http') ? $image : url($image)) }}@endif" target="_blank" rel="noopener noreferrer" title="Share on Pinterest" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 text-slate-200 transition-all hover:border-white/40 hover:bg-white/10 hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.5 2 2 6.5 2 12c0 4.1 2.5 7.6 6 9.1-.1-.8-.2-2 0-2.8.2-.8 1.4-5.8 1.4-5.8s-.3-.7-.3-1.7c0-1.6.9-2.8 2.1-2.8 1 0 1.5.7 1.5 1.6 0 1-.6 2.5-1 3.9-.3 1.1.6 2 1.7 2 2 0 3.4-2.6 3.4-5.7 0-2.3-1.6-4.1-4.5-4.1-3.3 0-5.3 2.4-5.3 5.1 0 .9.3 1.9.7 2.4a.3.3 0 0 1 .1.3l-.3 1.1c0 .2-.2.3-.4.2-1.4-.6-2-2.2-2-3.9 0-2.9 2.4-6.4 7.2-6.4 3.8 0 6.4 2.8 6.4 5.8 0 4-2.2 7-5.5 7-1.1 0-2.1-.6-2.5-1.3l-.7 2.6c-.2.9-.9 2-1.3 2.7A10 10 0 0 0 12 22c5.5 0 10-4.5 10-10S17.5 2 12 2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </x-ui.container>
    </section>

    <div class="bg-[#f8fafc]">
        @if($image)
            <section class="pt-10">
                <x-ui.container size="xl">
                    <figure class="relative overflow-hidden rounded-3xl border border-slate-200/90 bg-[#161b47] shadow-card-hover">
                        <div class="relative aspect-video w-full overflow-hidden sm:aspect-[21/9]">
                            <img src="{{ $image }}" alt="{{ $caseStudy->title }}" class="h-full w-full object-cover" width="1400" height="600" decoding="async">
                            <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-[#0a0e29]/85 via-[#191f52]/25 to-transparent p-6 sm:p-10">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-green text-white shadow-md">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-white sm:text-base">{{ $caseStudy->title }}</p>
                                            <p class="text-xs text-indigo-200">LedgerGenie Insights</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full border border-white/20 bg-white/15 px-3 py-1 text-xs font-semibold text-white">Featured Visual</span>
                                </div>
                            </div>
                        </div>
                    </figure>
                </x-ui.container>
            </section>
        @endif

        <section class="py-12">
            <x-ui.container size="xl">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12">
                    <aside class="order-2 space-y-6 lg:sticky lg:top-28 lg:order-1 lg:col-span-4">
                        @if($document->hasTableOfContents())
                            <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-card">
                                <div class="mb-4 flex items-center gap-2.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-brand-green"></span>
                                    <h2 class="text-sm font-bold uppercase tracking-wider text-brand-blue">Table of Contents</h2>
                                </div>
                                <nav
                                    aria-label="Table of contents"
                                    class="space-y-1.5 text-sm"
                                    x-data="{
                                        ids: @js(array_column($document->headings, 'id')),
                                        active: @js($document->headings[0]['id'] ?? ''),
                                        init() {
                                            const mark = () => {
                                                const line = 140;
                                                let current = this.ids[0] ?? '';
                                                for (const id of this.ids) {
                                                    const el = document.getElementById(id);
                                                    if (el && el.getBoundingClientRect().top <= line) {
                                                        current = id;
                                                    }
                                                }
                                                const scrolledToEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 8;
                                                if (scrolledToEnd && document.documentElement.scrollHeight > window.innerHeight + 200 && this.ids.length) {
                                                    current = this.ids[this.ids.length - 1];
                                                }
                                                this.active = current;
                                            };
                                            mark();
                                            window.addEventListener('scroll', mark, { passive: true });
                                            window.addEventListener('hashchange', mark);
                                        },
                                    }"
                                >
                                    @foreach($document->headings as $heading)
                                        <a
                                            href="#{{ $heading['id'] }}"
                                            @click="active = @js($heading['id'])"
                                            :aria-current="active === @js($heading['id']) ? 'location' : false"
                                            @class([
                                                'block rounded-lg border-l-2 px-3 py-1.5 transition-all',
                                                'pl-6' => $heading['level'] === 'h3',
                                                'pl-8' => $heading['level'] === 'h4',
                                            ])
                                            :class="active === @js($heading['id'])
                                                ? 'border-brand-blue bg-[#eef0fa]/70 font-semibold text-brand-blue'
                                                : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-brand-blue'"
                                        >{{ $heading['text'] }}</a>
                                    @endforeach
                                </nav>
                            </div>
                        @endif

                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-blue to-[#1e1e5c] p-6 text-white shadow-card">
                            <div class="pointer-events-none absolute -bottom-10 -right-10 h-36 w-36 rounded-full border border-white/15"></div>
                            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-brand-green text-white shadow-md">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <h2 class="text-lg font-bold leading-snug">Automate Your Close with Ledger Genie</h2>
                            <p class="mt-2 text-xs leading-relaxed text-indigo-100 sm:text-sm">
                                Sync bank statements, receipts, and invoices directly to your GL with 99.4% AI categorization accuracy.
                            </p>
                            <ul class="mt-4 space-y-2 text-xs text-indigo-100">
                                <li class="flex items-center gap-2">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-brand-green/25 font-bold text-brand-green">✓</span>
                                    <span>2-way QuickBooks, Xero &amp; NetSuite sync</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-brand-green/25 font-bold text-brand-green">✓</span>
                                    <span>Full audit trail &amp; confidence scoring</span>
                                </li>
                            </ul>
                            <button type="button" @click="$dispatch('open-free-trial-modal')" class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-green px-4 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-green-dark">
                                <span>Start 14-Day Free Trial</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        </div>
                    </aside>

                    <article class="order-1 rounded-3xl border border-slate-200/90 bg-white p-6 shadow-card sm:p-10 lg:order-2 lg:col-span-8 lg:p-12">
                        @if(filled($caseStudy->content))
                            <x-content.blocks :blocks="$caseStudy->content" :show-toc="false" />
                        @endif

                        <div class="mt-12 flex flex-col items-start justify-between gap-6 rounded-2xl border border-slate-200 bg-[#f8fafc] p-6 sm:flex-row sm:items-center sm:p-8">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-brand-green">See It On Your Own Ledger</span>
                                <h2 class="mt-1 text-xl font-bold text-slate-900">Ready to eliminate manual bank reconciliation?</h2>
                                <p class="mt-1 text-sm text-slate-600">Connect QuickBooks Online, Xero, or NetSuite in under 3 minutes.</p>
                            </div>
                            <div class="flex shrink-0 flex-wrap items-center gap-3">
                                <button type="button" @click="$dispatch('open-book-demo-modal')" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-brand-blue transition-all hover:border-brand-blue">Book a Demo</button>
                                <button type="button" @click="$dispatch('open-free-trial-modal')" class="rounded-xl bg-brand-green px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-green-dark">Start Free Trial</button>
                            </div>
                        </div>

                        @if($caseStudy->tags->isNotEmpty())
                            <div class="mt-8 flex flex-wrap gap-2">
                                @foreach($caseStudy->tags as $tag)
                                    <a href="{{ route('case-studies.index', ['tag' => $tag->slug]) }}" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 transition-colors hover:bg-[#eef0fa] hover:text-brand-blue">{{ $tag->name }}</a>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-10 flex items-center gap-5 border-t border-slate-200 pt-8">
                            <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-brand-blue text-xl font-bold text-white ring-4 ring-[#eef0fa]">{{ $caseStudy->initials() }}</span>
                            <p class="text-lg font-bold text-slate-900">{{ $caseStudy->byline() }}</p>
                        </div>
                    </article>
                </div>
            </x-ui.container>
        </section>

        @if($related->isNotEmpty())
            <section class="border-t border-slate-200/80 bg-white py-14">
                <x-ui.container size="xl">
                    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-green">Continue Reading</span>
                            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Related Case Studies</h2>
                        </div>
                        <a href="{{ route('case-studies.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue transition-colors hover:text-brand-green">
                            <span>View All Case Studies</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-7 md:grid-cols-3">
                        @foreach($related as $relatedStudy)
                            <x-case-study.card :case-study="$relatedStudy" />
                        @endforeach
                    </div>
                </x-ui.container>
            </section>
        @endif
    </div>
@endsection
