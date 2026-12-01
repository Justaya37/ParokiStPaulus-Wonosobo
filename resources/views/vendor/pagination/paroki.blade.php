@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="paroki-pagination-container">
        {{-- Counter Info Bahasa Indonesia --}}
        <div class="pagination-info">
            @if ($paginator->firstItem())
                Menampilkan <span>{{ $paginator->firstItem() }}</span>–<span>{{ $paginator->lastItem() }}</span> dari <span>{{ $paginator->total() }}</span> data
            @else
                Menampilkan <span>0</span> data dari total <span>{{ $paginator->total() }}</span> data (Halaman {{ $paginator->currentPage() }})
            @endif
        </div>

        {{-- Pagination Links --}}
        <ul class="pagination-list">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li class="pagination-item disabled" aria-disabled="true">
                    <span class="pagination-link">
                        <i class="fas fa-chevron-left" style="font-size: 0.75rem; margin-right: 0.35rem;"></i> Sebelumnya
                    </span>
                </li>
            @else
                <li class="pagination-item">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagination-link" aria-label="Halaman Sebelumnya">
                        <i class="fas fa-chevron-left" style="font-size: 0.75rem; margin-right: 0.35rem;"></i> Sebelumnya
                    </a>
                </li>
            @endif

            {{-- Elemen Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Pemisah Tiga Titik --}}
                @if (is_string($element))
                    <li class="pagination-item disabled" aria-disabled="true">
                        <span class="pagination-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Daftar Nomor Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-item active" aria-current="page">
                                <span class="pagination-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="pagination-item">
                                <a href="{{ $url }}" class="pagination-link" aria-label="Ke halaman {{ $page }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li class="pagination-item">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagination-link" aria-label="Halaman Berikutnya">
                        Berikutnya <i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-left: 0.35rem;"></i>
                    </a>
                </li>
            @else
                <li class="pagination-item disabled" aria-disabled="true">
                    <span class="pagination-link">
                        Berikutnya <i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-left: 0.35rem;"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
