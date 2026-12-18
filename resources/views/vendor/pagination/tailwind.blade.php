@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Navigasi halaman">
    <p class="pager-info">
        Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ number_format($paginator->total(), 0, ',', '.') }}</strong>
    </p>

    <div class="pager-links">
        @if ($paginator->onFirstPage())
            <span class="pager-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pager-btn" rel="prev" aria-label="Halaman sebelumnya">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pager-dots" aria-hidden="true">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pager-btn pager-page is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pager-btn pager-page" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pager-btn" rel="next" aria-label="Halaman berikutnya">›</a>
        @else
            <span class="pager-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">›</span>
        @endif
    </div>
</nav>
@endif
