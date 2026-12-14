@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Navigasi Halaman" class="custom-admin-pagination">
    <div class="pagination-info">
      Menampilkan <span>{{ $paginator->firstItem() }}</span> &ndash; <span>{{ $paginator->lastItem() }}</span> dari <span>{{ $paginator->total() }}</span> data
    </div>

    <ul class="pagination-links">
      {{-- Previous Page Link --}}
      @if ($paginator->onFirstPage())
        <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
          <span class="page-link">&laquo; Prev</span>
        </li>
      @else
        <li class="page-item">
          <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">&laquo; Prev</a>
        </li>
      @endif

      {{-- Pagination Elements --}}
      @foreach ($elements as $element)
        {{-- "Three Dots" Separator --}}
        @if (is_string($element))
          <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
        @endif

        {{-- Array Of Links --}}
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
            @else
              <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next Page Link --}}
      @if ($paginator->hasMorePages())
        <li class="page-item">
          <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">Next &raquo;</a>
        </li>
      @else
        <li class="page-item disabled" aria-disabled="true" aria-label="Berikutnya">
          <span class="page-link">Next &raquo;</span>
        </li>
      @endif
    </ul>
  </nav>
@elseif ($paginator->total() > 0)
  <div class="custom-admin-pagination single-page">
    <div class="pagination-info">
      Menampilkan seluruh <span>{{ $paginator->total() }}</span> data
    </div>
  </div>
@endif
