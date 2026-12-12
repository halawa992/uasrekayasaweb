<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Inventory - UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; display: flex; flex-direction: column; min-height: 100vh; }
        
        /* Navbar */
        .navbar-custom { background-color: #1e293b; padding: 12px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .navbar-custom .navbar-brand { color: white; font-size: 1.5rem; display: flex; align-items: center; letter-spacing: 0.5px;}
        .navbar-custom .navbar-brand img { height: 40px; width: 40px; object-fit: contain; background-color: white; padding: 4px; border-radius: 10px; margin-right: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);}
        
        /* Styling Brand Text Modern */
        .brand-text-custom { font-weight: 300; } /* Untuk kata 'Lab' */
        .brand-text-custom span { font-weight: 700; color: #3b82f6; } /* Untuk kata 'Inventory' */

        .navbar-custom .nav-link { color: #cbd5e1; font-weight: 500; margin: 0 10px; transition: 0.3s; position: relative; font-size: 0.95rem;}
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: white; }
        .navbar-custom .nav-link.active::after {
            content: ''; position: absolute; bottom: -5px; left: 0; width: 100%; height: 3px;
            background-color: #3b82f6; border-radius: 2px;
        }

        /* Footer */
        footer { background-color: #0f172a; color: #94a3b8; padding: 60px 0 20px; margin-top: auto; border-top: 5px solid #3b82f6; }
        footer a { color: #94a3b8; text-decoration: none; transition: 0.3s; }
        footer a:hover { color: white; padding-left: 5px; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <div class="brand-text-custom">Lab <span>Inventory</span></div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon bg-light"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}" href="{{ route('layanan') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('inventaris') ? 'active' : '' }}" href="{{ route('inventaris') }}">Data Sarana</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
                    <li class="nav-item ms-4">
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 shadow fw-bold">Login Admin <i class="bi bi-box-arrow-in-right ms-1"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Halaman -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="text-white mb-3 d-flex align-items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 35px; background: white; padding: 3px; border-radius: 8px; margin-right: 10px;">
                        <div class="brand-text-custom" style="font-size: 1.4rem;">Lab <span>Inventory</span></div>
                    </h4>
                    <p>Sistem informasi pendataan sarana dan prasarana laboratorium komputer untuk mendukung transparansi fasilitas kampus.</p>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white fw-bold mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('layanan') }}">Layanan</a></li>
                        <li class="mb-2"><a href="{{ route('inventaris') }}">Data Sarana</a></li>
                        <li class="mb-2"><a href="{{ route('tentang') }}">Tentang</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white fw-bold mb-3">Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Jl. Puspitek Raya No 10, Serpong</li>
                        <li class="mb-2"><i class="bi bi-envelope-fill text-primary me-2"></i> sistem_informasi@unpam.ac.id</li>
                        <li class="mb-2"><i class="bi bi-telephone-fill text-primary me-2"></i> (021) 742 7010</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} UAS Rekayasa Web - Ifolala Halawa. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>