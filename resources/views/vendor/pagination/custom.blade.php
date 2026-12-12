@if ($paginator->hasPages())
    <nav>
        <ul class="pagination justify-content-center gap-2">
            {{-- Tombol Sebelumnya (Kiri) --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="width: 40px; height: 40px; color: #1e293b;">&lsaquo;</a>
                </li>
            @endif

            {{-- Angka Halaman Saat Ini --}}
            <li class="page-item active" aria-current="page">
                <span class="page-link rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: #0d6efd; color: white; font-weight: bold;">
                    {{ $paginator->currentPage() }}
                </span>
            </li>

            {{-- Tombol Selanjutnya (Kanan) --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" href="{{ $paginator->nextPageUrl() }}" rel="next" style="width: 40px; height: 40px; color: #1e293b;">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif