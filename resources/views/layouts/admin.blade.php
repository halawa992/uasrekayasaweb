<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Inventaris Lab</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; overflow-x: hidden; }
        
        .sidebar {
            width: 250px; height: 100vh; position: fixed; top: 0; left: 0;
            background: #1e293b; color: white; transition: 0.3s; z-index: 1000;
        }
        
        /* Styling Logo & Teks Sidebar */
        .sidebar h4 { 
            padding: 20px 15px; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .sidebar h4 img {
            height: 35px; 
            width: 35px; 
            object-fit: contain; 
            background-color: white; 
            padding: 3px; 
            border-radius: 8px; 
            margin-right: 10px;
        }

        /* Teks Branding Modern */
        .brand-text-admin {
            font-size: 1.3rem;
            font-weight: 300; /* Tipis untuk kata 'Admin' */
            letter-spacing: 0.5px;
        }
        .brand-text-admin span {
            font-weight: 700; /* Tebal untuk kata 'Lab' */
            color: #3b82f6; /* Warna biru */
        }

        .sidebar .nav-link { color: #94a3b8; padding: 15px 20px; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: white; border-left: 4px solid #3b82f6;}
        
        .main-content { margin-left: 250px; padding: 30px; transition: 0.3s;}
        
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.show { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <div class="brand-text-admin">Admin <span>Lab</span></div>
        </h4>
        
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.sarana.*') ? 'active' : '' }}" href="{{ route('admin.sarana.index') }}">
                    <i class="bi bi-box-seam me-2"></i> Sarana Prasarana
                </a>
            </li>
            
            <!-- MENU KELOLA USER -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i> Kelola User
                </a>
            </li>

            <li class="nav-item mt-5 px-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar Atas -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm px-4 mb-4">
            <div class="container-fluid">
                <button class="btn btn-light d-md-none me-2" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-brand mb-0 h1 fs-5 fw-bold">@yield('title', 'Dashboard')</span>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 text-muted d-none d-md-block">Halo, <b>{{ Auth::user()->name }}</b></span>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=3b82f6&color=fff" class="rounded-circle" width="35">
                </div>
            </div>
        </nav>

        <!-- Konten Halaman -->
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    @stack('scripts')
</body>
</html>