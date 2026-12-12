@extends('layouts.public')

@section('content')
<div class="container py-5" style="margin-top: 50px;">
    <div class="row align-items-center g-5 bg-white p-4 p-md-5 rounded-4 shadow-sm">
        
        <!-- Kolom Kiri: Logo dalam Lingkaran -->
        <div class="col-md-6 d-flex justify-content-center">
            <div class="bg-white shadow-lg d-flex align-items-center justify-content-center" 
                 style="width: 300px; height: 300px; border-radius: 50%; border: 5px solid #f8fafc;">
                <img src="{{ asset('images/logo.png') }}" class="img-fluid p-3" alt="Logo Lab" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 50%;">
            </div>
        </div>

        <!-- Kolom Kanan: Teks Penjelasan -->
        <div class="col-md-6">
            <h6 class="text-primary fw-bold text-uppercase tracking-wide">Tentang Kami</h6>
            <h2 class="fw-bold mb-4">Laboratorium Komputer Universitas Pamulang</h2>
            <p class="text-muted" style="line-height: 1.8;">
                Laboratorium Komputer adalah pusat kegiatan praktikum bagi mahasiswa Program Studi Sistem Informasi. Kami berkomitmen menyediakan sarana dan prasarana terbaik untuk menunjang kompetensi mahasiswa di bidang teknologi informasi.
            </p>
            <ul class="list-unstyled mt-4">
                <li class="mb-3 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i> 
                    <span class="fw-semibold text-dark">Ruangan Ber-AC & Nyaman</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i> 
                    <span class="fw-semibold text-dark">Spesifikasi Komputer Tinggi</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i> 
                    <span class="fw-semibold text-dark">Jaringan Internet Stabil</span>
                </li>
            </ul>
        </div>
        
    </div>
</div>
@endsection