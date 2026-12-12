@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<style>
    .stat-card {
        border-radius: 15px; padding: 25px; color: white;
        position: relative; overflow: hidden;
        transition: transform 0.3s ease;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .card-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
    .card-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .card-red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
    
    .stat-icon {
        position: absolute; right: -10px; bottom: -15px;
        font-size: 6rem; opacity: 0.2; transform: rotate(-15deg);
    }
    .stat-title { font-size: 0.9rem; font-weight: 600; text-transform: uppercase; opacity: 0.9; }
    .stat-number { font-size: 2.5rem; font-weight: 700; margin-bottom: 0; }
    
    /* Container Grafik */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
        display: flex;
        justify-content: center;
    }
</style>

<!-- Kartu Statistik -->
<div class="row g-4">
    <div class="col-12 col-md-4">
        <div class="stat-card card-blue shadow">
            <div class="stat-title">Total Sarana</div>
            <h2 class="stat-number">{{ \App\Models\SaranaPrasarana::count() }}</h2>
            <i class="bi bi-box-seam stat-icon"></i>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card card-green shadow">
            <div class="stat-title">Kondisi Baik</div>
            <h2 class="stat-number">{{ \App\Models\SaranaPrasarana::where('kondisi', 'Baik')->count() }}</h2>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card card-red shadow">
            <div class="stat-title">Perlu Perbaikan</div>
            <h2 class="stat-number">{{ \App\Models\SaranaPrasarana::where('kondisi', '!=', 'Baik')->count() }}</h2>
            <i class="bi bi-tools stat-icon"></i>
        </div>
    </div>
</div>

<!-- Baris Grafik & Sambutan -->
<div class="row mt-4 g-4">
    <!-- Kolom Kiri: Grafik Doughnut -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4" style="color: #1e293b;"><i class="bi bi-pie-chart-fill text-primary me-2"></i> Distribusi Kondisi Sarana</h5>
                <div class="chart-container">
                    <canvas id="kondisiChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Sambutan -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 d-flex flex-column justify-content-center" style="border-left: 5px solid #3b82f6;">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                    <i class="bi bi-emoji-smile fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Selamat Datang!</h5>
                    <p class="text-muted small mb-0">{{ Auth::user()->name }}</p>
                </div>
            </div>
            <p class="text-muted small mb-0" style="line-height: 1.8;">
                Gunakan menu di sebelah kiri untuk mengelola data inventaris laboratorium. Pastikan setiap data yang Anda input selalu akurat dan terbaru.
            </p>
            <a href="{{ route('admin.sarana.index') }}" class="btn btn-primary mt-4 w-100 rounded-pill shadow-sm">
                Kelola Data Sarana <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Mengambil data dari database
        const dataBaik = {{ \App\Models\SaranaPrasarana::where('kondisi', 'Baik')->count() }};
        const dataRusakRingan = {{ \App\Models\SaranaPrasarana::where('kondisi', 'Rusak Ringan')->count() }};
        const dataRusakBerat = {{ \App\Models\SaranaPrasarana::where('kondisi', 'Rusak Berat')->count() }};
        const totalData = dataBaik + dataRusakRingan + dataRusakBerat;

        // Plugin untuk menampilkan teks di tengah Donut
        const centerTextPlugin = {
            id: 'centerText',
            beforeDraw: function(chart) {
                var width = chart.width,
                    height = chart.height,
                    ctx = chart.ctx;

                ctx.restore();
                var fontSize = (height / 114).toFixed(2);
                ctx.font = "bold " + fontSize + "em Poppins";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#1e293b"; // Warna text

                var text = totalData,
                    textX = Math.round((width - ctx.measureText(text).width) / 2),
                    textY = height / 2 - 10;

                ctx.fillText(text, textX, textY);

                // Teks kecil di bawah angka
                var subFontSize = (height / 300).toFixed(2);
                ctx.font = "normal " + subFontSize + "em Poppins";
                ctx.fillStyle = "#64748b"; // Warna abu-abu
                var subText = "Total Sarana",
                    subTextX = Math.round((width - ctx.measureText(subText).width) / 2),
                    subTextY = height / 2 + 20;
                
                ctx.fillText(subText, subTextX, subTextY);
                
                ctx.save();
            }
        };

        const ctx = document.getElementById('kondisiChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut', // Jenis grafik: Donat
            data: {
                labels: ['Kondisi Baik', 'Rusak Ringan', 'Rusak Berat'],
                datasets: [{
                    data: [dataBaik, dataRusakRingan, dataRusakBerat],
                    backgroundColor: [
                        '#10b981', // Hijau
                        '#f59e0b', // Kuning
                        '#ef4444'  // Merah
                    ],
                    borderColor: '#ffffff', // Garis putih antar potongan
                    borderWidth: 3,
                    hoverOffset: 15 // Efek membesar saat di-hover
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', // Membuat lubang tengah lebih besar (gaya modern)
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true, // Titik legenda berbentuk bulat
                            boxWidth: 10,
                            padding: 20,
                            font: {
                                family: 'Poppins',
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let value = context.parsed;
                                let percentage = total > 0 ? Math.round((value / total) * 100) + '%' : '0%';
                                return ' ' + context.label + ': ' + value + ' (' + percentage + ')';
                            }
                        }
                    }
                }
            },
            plugins: [centerTextPlugin] // Memanggil plugin teks tengah
        });
    });
</script>
@endpush