@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4">
        <div class="text-sm text-muted">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </div>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-gray-400 bg-white border border-gray-200" aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-white bg-brand-blue hover:bg-brand-blue-dark transition-colors">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-white bg-brand-blue hover:bg-brand-blue-dark transition-colors">Next</a>
            @else
                <span class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold text-gray-400 bg-white border border-gray-200" aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif
