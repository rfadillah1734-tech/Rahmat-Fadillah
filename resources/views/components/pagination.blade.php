@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi Halaman" class="flex items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
        <span class="hidden sm:inline font-body text-body-md text-light-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        <div class="flex sm:hidden w-full items-center justify-between gap-gutter-sm">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center px-gutter-md min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-lg">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center px-gutter-md min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    Sebelumnya
                </a>
            @endif

            <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center px-gutter-md min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center justify-center px-gutter-md min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-lg">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center px-gutter-md min-h-[40px] rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-lg">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center px-gutter-md min-h-[40px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary font-label text-label-lg tabular-nums">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg tabular-nums transition-colors duration-state-change ease-state-change">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center px-gutter-md min-h-[40px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center justify-center px-gutter-md min-h-[40px] rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-lg">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
