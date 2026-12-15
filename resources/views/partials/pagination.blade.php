@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Stránkování">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <a class="btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Předchozí</a>
        @endif
        <span class="muted">Strana {{ $paginator->currentPage() }} z {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Další</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
