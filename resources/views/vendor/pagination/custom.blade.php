@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Pagination Navigation" class="alc-pagination-container">
    <div class="alc-pagination-info">
      <span>Showing</span>
      @if ($paginator->firstItem())
        <strong>{{ $paginator->firstItem() }}</strong>
        <span>to</span>
        <strong>{{ $paginator->lastItem() }}</strong>
      @else
        <strong>{{ $paginator->count() }}</strong>
      @endif
      <span>of</span>
      <strong>{{ $paginator->total() }}</strong>
      <span>results</span>
    </div>

    <div class="alc-pagination-nav">
      {{-- Previous Page Link --}}
      @if ($paginator->onFirstPage())
        <span class="alc-page-link alc-page-prev disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
          <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;display:inline-block;vertical-align:middle;" aria-hidden="true">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
          </svg>
          <span class="alc-page-text">Prev</span>
        </span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="alc-page-link alc-page-prev" aria-label="@lang('pagination.previous')">
          <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;display:inline-block;vertical-align:middle;" aria-hidden="true">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
          </svg>
          <span class="alc-page-text">Prev</span>
        </a>
      @endif

      {{-- Pagination Elements --}}
      <div class="alc-page-numbers">
        @foreach ($elements as $element)
          {{-- "Three Dots" Separator --}}
          @if (is_string($element))
            <span class="alc-page-link alc-page-dots" aria-disabled="true">{{ $element }}</span>
          @endif

          {{-- Array Of Links --}}
          @if (is_array($element))
            @foreach ($element as $page => $url)
              @if ($page == $paginator->currentPage())
                <span class="alc-page-link active" aria-current="page">{{ $page }}</span>
              @else
                <a href="{{ $url }}" class="alc-page-link">{{ $page }}</a>
              @endif
            @endforeach
          @endif
        @endforeach
      </div>

      {{-- Next Page Link --}}
      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="alc-page-link alc-page-next" aria-label="@lang('pagination.next')">
          <span class="alc-page-text">Next</span>
          <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;display:inline-block;vertical-align:middle;" aria-hidden="true">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
          </svg>
        </a>
      @else
        <span class="alc-page-link alc-page-next disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
          <span class="alc-page-text">Next</span>
          <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="width:16px;height:16px;display:inline-block;vertical-align:middle;" aria-hidden="true">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
          </svg>
        </span>
      @endif
    </div>
  </nav>
@endif
