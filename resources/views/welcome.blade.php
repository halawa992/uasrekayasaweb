@extends('layouts.public')

@section('content')
<div class="hero" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #3b82f6 100%); color: white; padding: 120px 0 100px;">
    <div class="container text-center">
        <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 fw-normal">Sistem Informasi Terpadu</span>
        <h1 class="fw-bold mb-3" style="font-size: 3.5rem;">Pusat Inventaris<br>Sarana & Prasarana</h1>
        <p class="lead mb-4">Mewujudkan transparansi fasilitas laboratorium komputer untuk kenyamanan kegiatan belajar mengajar.</p>
        <a href="{{ route('inventaris') }}" class="btn btn-light btn-lg px-4 py-2 rounded-pill fw-bold text-primary shadow">Lihat Data <i class="bi bi-search ms-2"></i></a>
    </div>
</div>

<div class="container" style="margin-top: -60px; position: relative; z-index: 10;">
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center border-bottom border-primary border-4 rounded-4 bg-white">
                <h1 class="fw-bold text-primary mb-0">{{ $sarana->count() }}</h1>
                <p class="text-muted mb-0 fw-semibold">Total Sarana</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center border-bottom border-success border-4 rounded-4 bg-white">
                <h1 class="fw-bold text-success mb-0">{{ $sarana->where('kondisi', 'Baik')->count() }}</h1>
                <p class="text-muted mb-0 fw-semibold">Kondisi Baik</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center border-bottom border-danger border-4 rounded-4 bg-white">
                <h1 class="fw-bold text-danger mb-0">{{ $sarana->whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat'])->count() }}</h1>
                <p class="text-muted mb-0 fw-semibold">Perlu Perbaikan</p>
            </div>
        </div>
    </div>
</div>
@endsection