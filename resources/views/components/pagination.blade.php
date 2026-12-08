@props([
    'paginator',
    'label' => 'data',
])

@if ($paginator->total() > 0)
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = max(1, $paginator->lastPage());
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3.5 print:hidden">
        <p class="text-xs text-muted tabular-nums">
            Menampilkan <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-ink">{{ $paginator->total() }}</span> {{ $label }}
            (Halaman {{ $currentPage }} dari {{ $lastPage }})
        </p>

        <nav aria-label="Navigasi halaman {{ $label }}" class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex min-h-9 items-center rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-slate-400">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-secondary min-h-9 px-3 py-1.5 text-xs">
                    Sebelumnya
                </a>
            @endif

            @if ($startPage > 1)
                <a href="{{ $paginator->url(1) }}" class="btn-secondary min-h-9 min-w-9 px-2.5 py-1.5 text-xs tabular-nums">1</a>
                @if ($startPage > 2)
                    <span class="px-1 text-xs text-muted">&hellip;</span>
                @endif
            @endif

            @for ($page = $startPage; $page <= $endPage; $page++)
                @if ($page === $currentPage)
                    <span aria-current="page" class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-md border border-brand bg-brand px-2.5 py-1.5 text-xs font-bold text-white tabular-nums">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="btn-secondary min-h-9 min-w-9 px-2.5 py-1.5 text-xs tabular-nums">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if ($endPage < $lastPage)
                @if ($endPage < $lastPage - 1)
                    <span class="px-1 text-xs text-muted">&hellip;</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}" class="btn-secondary min-h-9 min-w-9 px-2.5 py-1.5 text-xs tabular-nums">{{ $lastPage }}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-secondary min-h-9 px-3 py-1.5 text-xs">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="inline-flex min-h-9 items-center rounded-md border border-line bg-surface px-3 py-1.5 text-xs font-semibold text-slate-400">
                    Berikutnya
                </span>
            @endif
        </nav>
    </div>
@endif
