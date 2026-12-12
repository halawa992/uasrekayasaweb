@extends('layouts.public')

@section('content')
<div class="container py-5" style="margin-top: 30px;">
    
    <!-- Header: Judul dan Pencarian -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-3 mb-md-0">
            <h2 class="fw-bold mb-0">Daftar Sarana & Prasarana</h2>
        </div>
        <div class="col-md-6">
            <!-- Form Pencarian -->
            <form action="{{ route('inventaris') }}" method="GET" class="d-flex justify-content-md-end">
                <div class="input-group" style="max-width: 400px; width: 100%;">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, jenis, atau lokasi..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                    @if(request('search'))
                        <a href="{{ route('inventaris') }}" class="btn btn-outline-danger">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Grid Data Sarana -->
    <div class="row g-4 mb-5">
        @forelse($sarana as $item)
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden" style="transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                @if($item->gambar)
                    <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->nama_sarana }}" style="height: 220px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="No Image" style="height: 220px; object-fit: cover;">
                @endif
                
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-secondary px-2 py-1">SRN-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                        @if($item->kondisi == 'Baik')
                            <span class="badge bg-success px-2 py-1">Baik</span>
                        @elseif($item->kondisi == 'Rusak Ringan')
                            <span class="badge bg-warning text-dark px-2 py-1">Rusak Ringan</span>
                        @else
                            <span class="badge bg-danger px-2 py-1">Rusak Berat</span>
                        @endif
                    </div>
                    <h5 class="card-title fw-bold text-dark">{{ $item->nama_sarana }}</h5>
                    <p class="card-text text-muted mb-2"><i class="bi bi-tag-fill text-primary me-2"></i> {{ $item->jenis }}</p>
                    <p class="card-text text-muted mb-4"><i class="bi bi-geo-alt-fill text-danger me-2"></i> {{ $item->lokasi }}</p>
                    
                    <!-- Tombol Lihat Detail -->
                    <button class="btn btn-outline-primary w-100 mt-auto fw-bold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}">
                        <i class="bi bi-eye me-1"></i> Lihat Detail
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL LIHAT DETAIL -->
        <div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-light border-0">
                        <h5 class="modal-title fw-bold">Detail Sarana Prasarana</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <div class="col-md-6">
                                @if($item->gambar)
                                    <img src="{{ asset($item->gambar) }}" class="img-fluid w-100 h-100" alt="{{ $item->nama_sarana }}" style="object-fit: cover; min-height: 350px;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white h-100" style="min-height: 350px;">Tidak ada gambar</div>
                                @endif
                            </div>
                            <div class="col-md-6 p-4">
                                <span class="badge bg-secondary mb-3">SRN-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="fw-bold mb-3">{{ $item->nama_sarana }}</h3>
                                
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="text-muted" width="35%">Jenis</td>
                                        <td class="fw-semibold">: {{ $item->jenis }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kondisi</td>
                                        <td class="fw-semibold">: {{ $item->kondisi }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi</td>
                                        <td class="fw-semibold">: {{ $item->lokasi }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Catatan</td> 
                                        <td class="fw-semibold">: {{ $item->catatan ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
            <h4 class="text-muted">Data sarana tidak ditemukan.</h4>
        </div>
        @endforelse
    </div>

    <!-- Pagination Custom -->
    <div class="d-flex justify-content-center mt-5">
        {{ $sarana->links('vendor.pagination.custom') }}
    </div>

</div>
@endsection