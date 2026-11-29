@if ($paginator->hasPages())
<nav class="pagination" aria-label="Pagination">
  @if ($paginator->onFirstPage())
    <span class="pg-btn is-disabled" aria-hidden="true">← Prev</span>
  @else
    <a class="pg-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Prev</a>
  @endif
  @foreach ($elements as $element)
    @if (is_string($element))
      <span class="pg-gap">{{ $element }}</span>
    @endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span class="pg-num is-current" aria-current="page">{{ $page }}</span>
        @else
          <a class="pg-num" href="{{ $page == 1 ? strtok($url, '?') : $url }}">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach
  @if ($paginator->hasMorePages())
    <a class="pg-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next →</a>
  @else
    <span class="pg-btn is-disabled" aria-hidden="true">Next →</span>
  @endif
</nav>
@endif
