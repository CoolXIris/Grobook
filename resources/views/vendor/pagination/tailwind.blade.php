@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-wrap items-center justify-between gap-3">
        <p class="font-mono text-xs text-muted">
            {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} / {{ $paginator->total() }} hasil
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="flex size-8 items-center justify-center rounded-lg border border-line bg-surface text-faint opacity-60" aria-hidden="true">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex size-8 items-center justify-center rounded-lg border border-line bg-card text-muted transition hover:border-brand hover:text-brand" aria-label="{{ __('pagination.previous') }}">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 font-mono text-xs text-faint" aria-disabled="true">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="flex size-8 items-center justify-center rounded-lg bg-brand font-mono text-xs font-semibold text-white shadow-[0_2px_8px_-2px_rgb(10_110_189/0.6)]" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="flex size-8 items-center justify-center rounded-lg border border-line bg-card font-mono text-xs text-muted transition hover:border-brand hover:text-brand" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex size-8 items-center justify-center rounded-lg border border-line bg-card text-muted transition hover:border-brand hover:text-brand" aria-label="{{ __('pagination.next') }}">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span class="flex size-8 items-center justify-center rounded-lg border border-line bg-surface text-faint opacity-60" aria-hidden="true">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif