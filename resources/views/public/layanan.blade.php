@extends('layouts.public')

@section('content')
<div class="container py-5" style="margin-top: 50px;">
    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase">Mengapa Kami?</h6>
        <h2 class="fw-bold">Fasilitas Laboratorium Terbaik</h2>
        <p class="text-muted">Kami berkomitmen memberikan pelayanan dan fasilitas maksimal.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100 text-center">
                <div class="mx-auto bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-pc-display fs-1"></i>
                </div>
                <h4 class="fw-bold">Peralatan Modern</h4>
                <p class="text-muted mb-0">Komputer spesifikasi tinggi yang selalu di-*update* untuk mendukung *software* praktikum terbaru.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100 text-center">
                <div class="mx-auto bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-shield-check fs-1"></i>
                </div>
                <h4 class="fw-bold">Pemeliharaan Rutin</h4>
                <p class="text-muted mb-0">Tim teknisi kami secara berkala mengecek kondisi sarana agar selalu nyaman digunakan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100 text-center">
                <div class="mx-auto bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-wifi fs-1"></i>
                </div>
                <h4 class="fw-bold">Fasilitas Lengkap</h4>
                <p class="text-muted mb-0">Dilengkapi dengan jaringan internet cepat, pendingin ruangan (AC), dan fasilitas pendukung lainnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection