@extends('layouts.app')

@php
    $filterQuery = array_filter([
        'tag' => $activeTag,
        'q' => $search !== '' ? $search : null,
    ], fn (mixed $value): bool => is_string($value) && $value !== '');
@endphp

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-[#070b24] via-[#0e1438] to-[#1b2259] pt-8 pb-6 text-white lg:pt-10 lg:pb-8">
        <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-65" viewBox="0 0 1440 420" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <radialGradient id="blogWaveGlow" cx="72%" cy="48%" r="45%">
                    <stop offset="0%" stop-color="#8b5cf6" stop-opacity="0.38" />
                    <stop offset="50%" stop-color="#3b82f6" stop-opacity="0.16" />
                    <stop offset="100%" stop-color="#070b24" stop-opacity="0" />
                </radialGradient>
                <linearGradient id="blogStroke1" x1="200" y1="0" x2="1440" y2="380" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.05" />
                    <stop offset="55%" stop-color="#818cf8" stop-opacity="0.45" />
                    <stop offset="100%" stop-color="#c084fc" stop-opacity="0.15" />
                </linearGradient>
                <linearGradient id="blogStroke2" x1="450" y1="420" x2="1440" y2="60" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#4caf50" stop-opacity="0.05" />
                    <stop offset="50%" stop-color="#6366f1" stop-opacity="0.5" />
                    <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.15" />
                </linearGradient>
            </defs>
            <rect width="1440" height="420" fill="url(#blogWaveGlow)" />
            <path d="M520 -40 C 760 190, 1080 260, 1480 120" stroke="url(#blogStroke1)" stroke-width="1.6" />
            <path d="M680 -60 C 890 220, 1180 310, 1490 240" stroke="url(#blogStroke2)" stroke-width="1.4" />
            <path d="M420 440 C 740 240, 1060 150, 1480 310" stroke="url(#blogStroke1)" stroke-width="1.2" />
            <circle cx="965" cy="186" r="3" fill="#a5b4fc" fill-opacity="0.7" />
        </svg>

        <x-ui.container size="xl" class="relative z-10">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-200">
                <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                <span>Insights</span>
            </div>

            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-[44px] lg:leading-tight">
                        LedgerGenie Blog
                    </h1>
                    <p class="mt-3.5 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                        Practical notes on bookkeeping automation, client workflows, and how finance teams get more done with less manual work.
                    </p>
                </div>

                <form method="get" action="{{ route('blogs.index') }}" class="w-full shrink-0 lg:w-[440px]" role="search">
                    @if($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    @if($activeTag)
                        <input type="hidden" name="tag" value="{{ $activeTag }}">
                    @endif
                    <div class="flex items-center rounded-2xl border border-white/20 bg-white p-1.5 shadow-xl">
                        <span class="pl-3.5 pr-2 text-slate-400" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <label for="blog-search" class="sr-only">Search articles</label>
                        <input
                            id="blog-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Search articles..."
                            class="w-full bg-transparent px-1 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                        >
                        <button type="submit" class="shrink-0 rounded-xl bg-[#191f52] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-brand-blue sm:text-sm">
                            Search
                        </button>
                    </div>
                </form>
            </div>

            <div class="blog-pills mt-6 flex items-center gap-2.5 overflow-x-auto pb-1">
                <a
                    href="{{ route('blogs.index', $filterQuery) }}"
                    @class([
                        'shrink-0 whitespace-nowrap rounded-full px-4 py-2 text-xs transition-all sm:text-sm',
                        'bg-white font-semibold text-slate-900 shadow-sm' => $activeCategory === null,
                        'border border-white/15 bg-white/[0.07] font-medium text-slate-200 hover:bg-white/15' => $activeCategory !== null,
                    ])
                >All Posts</a>

                @foreach($categories as $category)
                    <a
                        href="{{ route('blogs.index', array_merge($filterQuery, ['category' => $category->slug])) }}"
                        @class([
                            'inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-full px-4 py-2 text-xs transition-all sm:text-sm',
                            'bg-white font-semibold text-slate-900 shadow-sm' => $activeCategory === $category->slug,
                            'border border-white/15 bg-white/[0.07] font-medium text-slate-200 hover:bg-white/15' => $activeCategory !== $category->slug,
                        ])
                    >
                        @if($category->slug === 'workflows')
                            <span @class([
                                'rounded px-1 py-0.5 text-[10px] font-bold',
                                'bg-brand-blue/10 text-brand-blue' => $activeCategory === $category->slug,
                                'bg-white/15' => $activeCategory !== $category->slug,
                            ])>AI</span>
                        @else
                            <x-blog.category-icon :slug="$category->slug" @class([
                                'text-brand-blue' => $activeCategory === $category->slug,
                                'text-indigo-200' => $activeCategory !== $category->slug,
                            ]) />
                        @endif
                        <span>{{ $category->name }} ({{ $category->published_count }})</span>
                    </a>
                @endforeach
            </div>
        </x-ui.container>
    </section>

    <div class="bg-[#f8fafc]">
        @if($featured)
            <section class="pt-10 pb-4">
                <x-ui.container size="xl">
                    @php
                        $featuredImage = $featured->getFeaturedImageUrl(\App\Modules\Blog\Models\Article::mediaConversionsEnabled() ? 'large' : '');
                        $featuredCategory = $featured->categories->first();
                    @endphp
                    <a href="{{ route('blog.show', ['slug' => $featured->slug]) }}" class="group grid grid-cols-1 overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-card transition-all duration-300 hover:shadow-card-hover lg:grid-cols-12">
                        <div class="relative min-h-[260px] overflow-hidden bg-[#161b47] sm:min-h-[320px] lg:col-span-6">
                            @if($featuredImage)
                                <img src="{{ $featuredImage }}" alt="" class="h-full w-full object-cover opacity-35 transition-transform duration-500 group-hover:scale-105" width="960" height="580" decoding="async">
                            @endif
                            <div class="absolute inset-0 flex flex-col justify-between bg-gradient-to-br from-brand-blue/90 via-[#191f52]/85 to-[#0d1233]/95 p-6 sm:p-8">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/15 px-3 py-1 text-xs font-semibold text-white">
                                        <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                                        Latest Article
                                    </span>
                                    <span class="rounded-full bg-white/10 px-2.5 py-1 text-xs font-medium text-indigo-200">Latest update</span>
                                </div>

                                <div class="my-auto rounded-2xl border border-white/15 bg-white/10 p-5 text-white shadow-lg">
                                    <div class="mb-3 flex items-center justify-between gap-3">
                                        <span class="text-xs font-semibold text-indigo-200">{{ $featuredCategory->name ?? 'Latest Insights' }}</span>
                                        <span class="rounded-full bg-brand-green/25 px-2 py-0.5 text-[11px] font-bold text-[#81e685]">New Article</span>
                                    </div>
                                    <p class="line-clamp-3 text-base font-bold leading-snug sm:text-lg" aria-hidden="true">{{ $featured->title }}</p>
                                </div>

                                <div class="flex items-center justify-between text-xs text-indigo-200">
                                    <span>LedgerGenie Insights</span>
                                    <span class="font-semibold text-white">Article Visual</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-6">
                            <div class="mb-4 flex flex-wrap items-center gap-3 text-xs font-semibold">
                                @if($featuredCategory)
                                    <span class="rounded-full bg-[#eef0fa] px-3 py-1 text-brand-blue">{{ $featuredCategory->name }}</span>
                                    <span class="text-slate-400" aria-hidden="true">•</span>
                                @endif
                                @if($featured->published_at)
                                    <time class="font-medium text-slate-500" datetime="{{ $featured->published_at->toDateString() }}">{{ $featured->published_at->format('M j, Y') }}</time>
                                    <span class="text-slate-400" aria-hidden="true">•</span>
                                @endif
                                <span class="inline-flex items-center gap-1 font-medium text-slate-500">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-green"></span>
                                    {{ $featured->readingTimeShortLabel() }}
                                </span>
                            </div>

                            <h2 class="text-2xl font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-brand-blue sm:text-3xl">
                                {{ $featured->title }}
                            </h2>

                            @if(filled($featured->excerpt))
                                <p class="mt-3.5 text-sm leading-relaxed text-[#334155] sm:text-base">{{ $featured->excerpt }}</p>
                            @endif

                            <div class="mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-blue text-sm font-bold text-white ring-2 ring-[#eef0fa]">{{ $featured->initials() }}</span>
                                    <p class="text-sm font-semibold text-slate-900">{{ $featured->byline() }}</p>
                                </div>
                                <span class="inline-flex items-center gap-2 text-sm font-semibold text-brand-blue transition-colors group-hover:text-brand-green">
                                    <span>Read Article</span>
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#eef0fa] transition-all group-hover:bg-brand-green group-hover:text-white">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </a>
                </x-ui.container>
            </section>
        @endif

        <section class="py-10">
            <x-ui.container size="xl">
                @if($posts->isEmpty() && ! $featured)
                    <div class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#eef0fa] text-brand-blue">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $filtered ? 'No matching articles found' : 'No posts yet' }}</h2>
                        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                            {{ $filtered ? 'Try clearing your search filter or select All Posts to browse the full library.' : 'Published articles will appear here.' }}
                        </p>
                        @if($filtered)
                            <a href="{{ route('blogs.index') }}" class="mt-5 inline-flex rounded-full bg-brand-blue px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-blue-dark">Reset Filters</a>
                        @endif
                    </div>
                @elseif($posts->isNotEmpty())
                    <div class="mb-7 flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900 sm:text-2xl">Accounting Insights &amp; Expert Articles</h2>
                            <p class="mt-0.5 text-sm text-slate-500">
                                Showing {{ $posts->firstItem() }}–{{ $posts->lastItem() }} of {{ $posts->total() }} {{ $posts->total() === 1 ? 'article' : 'articles' }}
                            </p>
                            @if($search !== '' || $activeTag)
                                <p class="mt-1 text-sm text-slate-500">
                                    @if($search !== '')
                                        Searching for “{{ $search }}”.
                                    @endif
                                    @if($activeTag)
                                        Tag: {{ $activeTag }}.
                                    @endif
                                    <a href="{{ route('blogs.index', array_filter(['category' => $activeCategory])) }}" class="font-semibold text-brand-blue hover:text-brand-green">Clear</a>
                                </p>
                            @endif
                        </div>
                        <div class="rounded-full bg-[#eef0fa] px-3 py-1.5 text-xs font-semibold text-brand-blue">
                            Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($posts as $post)
                            <x-blog.card :article="$post" />
                        @endforeach
                    </div>

                    {{ $posts->links('blogs.pagination') }}
                @endif
            </x-ui.container>
        </section>

        <section id="blog-newsletter" class="pb-12 pt-2">
            <x-ui.container size="xl">
                <div class="relative overflow-hidden rounded-3xl bg-brand-blue px-6 py-12 shadow-card-hover sm:px-12 sm:py-14">
                    <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-24 right-10 h-80 w-80 rounded-full border border-brand-green/30"></div>
                    <div class="pointer-events-none absolute right-1/3 top-10 h-3 w-3 rounded-full bg-brand-green"></div>

                    <div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                        <div class="text-white lg:col-span-7">
                            <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">
                                <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                                <span>The Autonomous Ledger Digest</span>
                            </div>
                            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                                Get Weekly AI Bookkeeping &amp; Close Checklists in Your Inbox
                            </h2>
                            <p class="mt-3 max-w-xl text-sm text-indigo-100/90 sm:text-base">
                                Join 14,500+ Controllers, CPAs, and CAS firm partners receiving practical workflows on automated reconciliation, OCR accuracy, and ERP sync hygiene.
                            </p>
                        </div>

                        <div class="lg:col-span-5">
                            <form method="post" action="{{ route('blogs.subscribe') }}" class="flex flex-col gap-2 rounded-2xl border border-white/15 bg-white/10 p-2 sm:flex-row">
                                @csrf
                                <label for="newsletter-email" class="sr-only">Email address</label>
                                <input
                                    id="newsletter-email"
                                    type="email"
                                    name="email"
                                    required
                                    value="{{ old('email') }}"
                                    placeholder="you@accountingfirm.com"
                                    autocomplete="email"
                                    class="flex-1 rounded-xl bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-green"
                                >
                                <button type="submit" class="whitespace-nowrap rounded-xl bg-brand-green px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-green-dark">
                                    Subscribe Free
                                </button>
                            </form>
                            @error('email')
                                <p class="mt-2.5 px-1 text-[11px] font-medium text-red-200">{{ $message }}</p>
                            @enderror
                            @if(session('newsletter_status'))
                                <p class="mt-2.5 px-1 text-[11px] font-medium text-[#b7f0b9]">{{ session('newsletter_status') }}</p>
                            @else
                                <p class="mt-2.5 px-1 text-[11px] text-indigo-200">Zero spam. Unsubscribe in one click. SOC 2 Type II compliant privacy.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </x-ui.container>
        </section>
    </div>
@endsection
