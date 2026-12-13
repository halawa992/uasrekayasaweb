@extends('layouts.public')

@section('content')
<div class="container py-5" style="margin-top: 50px;">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Galeri Laboratorium</h2>
        <p class="text-muted">Dokumentasi fasilitas dan kegiatan di Laboratorium Komputer.</p>
    </div>
    
    <div class="row g-4">
        @forelse($galleries as $item)
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <img src="{{ asset($item->image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 250px; object-fit: cover;">
                <div class="card-body text-center bg-white p-3">
                    <h5 class="fw-bold text-dark mb-0">{{ $item->title }}</h5>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h4 class="text-muted">Belum ada foto galeri.</h4>
        </div>
        @endforelse
    </div>
</div>
@endsection