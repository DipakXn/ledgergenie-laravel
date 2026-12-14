{{-- ============================================================
     Resources Nav Menu (Desktop) — same shell pattern as Product
     ============================================================ --}}
@php
    use App\Support\Frontend\ResourcesMenuHighlights;

    $resourcesItems = \App\Support\Frontend\ResourcesMenu::items();
    $latestArticle = ResourcesMenuHighlights::latestArticle();
    $latestCaseStudy = ResourcesMenuHighlights::latestCaseStudy();

    $articleImage = $latestArticle
        ? $latestArticle->getFeaturedImageUrl(\App\Modules\Blog\Models\Article::mediaConversionsEnabled() ? 'thumbnail' : '')
        : null;
    $caseStudyImage = $latestCaseStudy
        ? $latestCaseStudy->getFeaturedImageUrl(\App\Modules\CaseStudies\Models\CaseStudy::mediaConversionsEnabled() ? 'thumbnail' : '')
        : null;

    $articleMeta = $latestArticle
        ? collect([
            $latestArticle->published_at?->format('M j, Y'),
            $latestArticle->readingTimeShortLabel(),
        ])->filter()->implode(' · ')
        : null;

    $caseStudyMeta = $latestCaseStudy
        ? collect([
            $latestCaseStudy->published_at?->format('M j, Y'),
            $latestCaseStudy->readingTimeShortLabel(),
        ])->filter()->implode(' · ')
        : null;
@endphp

<div
    id="resources-nav-menu"
    x-show="$store.resourcesMenu.open"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    class="resources-nav-menu hidden lg:block fixed left-0 right-0 top-16 lg:top-20 z-30"
    role="region"
    aria-label="Resources menu"
>
    {{-- Backdrop --}}
    <div
        class="fixed inset-0 top-16 lg:top-20 bg-[#0A0F1E]/40 backdrop-blur-[3px]"
        @click="$store.resourcesMenu.close()"
        aria-hidden="true"
    ></div>

    {{-- Panel --}}
    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 -mt-1">
        <div class="product-mega-menu__panel resources-nav-menu__panel overflow-hidden rounded-2xl border border-white/20 bg-white shadow-[0_24px_60px_-12px_rgba(10,15,30,0.35)]">
            <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_1fr] min-h-0">
                {{-- Browse links --}}
                <div class="resources-nav-menu__grid bg-white py-1">
                    @foreach($resourcesItems as $item)
                        @php
                            $itemActive = Request::routeIs(...($item['active'] ?? [$item['route']]));
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @click="$store.resourcesMenu.close(); $store.productMenu.close()"
                            class="product-mega-menu__cell resources-nav-menu__cell group flex items-center gap-4 py-5 transition-colors hover:bg-slate-50/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-blue/30 {{ $itemActive ? 'bg-brand-blue/[0.04]' : '' }}"
                            @if($itemActive) aria-current="page" @endif
                        >
                            <span @class([
                                'product-mega-menu__icon flex-shrink-0 flex items-center justify-center w-11 h-11 rounded-xl',
                                'product-mega-menu__icon--blue' => ($item['tone'] ?? 'blue') === 'blue',
                                'product-mega-menu__icon--green' => ($item['tone'] ?? 'blue') === 'green',
                                'product-mega-menu__icon--purple' => ($item['tone'] ?? 'blue') === 'purple',
                            ])>
                                @include('components.layout.partials.product-menu-icon', ['icon' => $item['icon']])
                            </span>

                            <span class="min-w-0 flex-1 pr-2">
                                <span class="block text-[15px] font-semibold text-brand-blue leading-snug group-hover:text-brand-blue-dark transition-colors">
                                    {{ $item['title'] }}
                                </span>
                                <span class="block mt-1 text-sm text-gray-500 leading-snug">
                                    {{ $item['description'] }}
                                </span>
                            </span>

                            <span class="product-mega-menu__arrow flex-shrink-0 text-brand-blue/50 transition-colors group-hover:text-brand-blue" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Latest highlights --}}
                <aside class="resources-nav-menu__spotlight flex flex-col justify-center gap-3 border-t border-slate-200/80 bg-slate-50/90 p-5 lg:border-l lg:border-t-0 lg:p-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Latest from our resources</p>

                    @if($latestArticle)
                        @include('components.layout.partials.resources-nav-spotlight-card', [
                            'url' => $latestArticle->publicUrl(),
                            'label' => 'Blog',
                            'title' => $latestArticle->title,
                            'imageUrl' => $articleImage,
                            'meta' => $articleMeta,
                        ])
                    @endif

                    @if($latestCaseStudy)
                        @include('components.layout.partials.resources-nav-spotlight-card', [
                            'url' => $latestCaseStudy->publicUrl(),
                            'label' => 'Case Study',
                            'title' => $latestCaseStudy->title,
                            'imageUrl' => $caseStudyImage,
                            'meta' => $caseStudyMeta,
                        ])
                    @endif

                    @if(! $latestArticle && ! $latestCaseStudy)
                        <p class="text-sm leading-relaxed text-slate-500">
                            Published blog posts and case studies will appear here.
                        </p>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</div>