@if ($paginator->hasPages())
    <nav class="pagination">
        @if ($paginator->onFirstPage())
            <span class="disabled">&laquo; Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Anterior</a>
        @endif

        <span>Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Próxima &raquo;</a>
        @else
            <span class="disabled">Próxima &raquo;</span>
        @endif
    </nav>
@endif
