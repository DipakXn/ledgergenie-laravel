@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Blog Archive Pagination" class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200/80 pt-8 sm:flex-row">
        <p class="text-xs font-medium text-slate-500 sm:text-sm">
            Showing <span class="font-semibold text-slate-900">{{ $paginator->firstItem() }}</span>
            to <span class="font-semibold text-slate-900">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-slate-900">{{ $paginator->total() }}</span> posts
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
            @if ($paginator->onFirstPage())
                <span class="cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-300 sm:text-sm" aria-disabled="true">« First</span>
                <span class="cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-300 sm:text-sm" aria-disabled="true">← Prev</span>
            @else
                <a href="{{ $paginator->url(1) }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition-all hover:border-brand-blue hover:text-brand-blue sm:text-sm">« First</a>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition-all hover:border-brand-blue hover:text-brand-blue sm:text-sm">← Prev</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-blue text-xs font-bold text-white shadow-sm ring-2 ring-brand-blue/20 sm:h-10 sm:w-10 sm:text-sm" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 transition-all hover:border-brand-blue hover:text-brand-blue sm:h-10 sm:w-10 sm:text-sm">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition-all hover:border-brand-blue hover:text-brand-blue sm:text-sm">Next →</a>
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="rounded-xl border border-brand-blue/30 bg-[#eef0fa] px-3.5 py-2 text-xs font-semibold text-brand-blue transition-all hover:bg-brand-blue hover:text-white sm:text-sm">Last »</a>
            @else
                <span class="cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-300 sm:text-sm" aria-disabled="true">Next →</span>
                <span class="cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-300 sm:text-sm" aria-disabled="true">Last »</span>
            @endif
        </div>
    </nav>
@endif
