@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pt-gutter-sm">
        <p class="font-body text-body-sm text-light-on-surface-variant">
            Halaman <span class="font-label text-light-primary tabular-nums">{{ $paginator->currentPage() }}</span>
            dari <span class="tabular-nums">{{ $paginator->lastPage() }}</span>
        </p>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant/60 font-label text-label-md" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors duration-150">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-gutter-xs font-label text-label-md text-light-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center min-w-8 h-8 px-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-8 h-8 px-gutter-xs rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-md tabular-nums hover:bg-light-surface-container-low transition-colors duration-150" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors duration-150">Berikutnya</a>
            @else
                <span class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant/60 font-label text-label-md" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
