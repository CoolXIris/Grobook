@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost btn-sm pointer-events-none opacity-50">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm">&larr; Sebelumnya</a>
        @endif
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm">Berikutnya &rarr;</a>
        @else
            <span class="btn btn-ghost btn-sm pointer-events-none opacity-50">Berikutnya &rarr;</span>
        @endif
    </nav>
@endif