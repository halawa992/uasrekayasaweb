<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        body {
            background-image: url('{{ asset('images/bg-unpam.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Overlay gelap transparan */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(15, 23, 42, 0.65);
            z-index: 1;
        }

        /* Card Login - Dirampingkan */
        .login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 380px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            padding: 30px 25px;
            color: white;
            transition: 0.3s ease-in-out;
        }
        
        .login-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        /* Teks Branding Modern */
        .login-card h4 { text-shadow: 0 2px 5px rgba(0,0,0,0.5); margin-bottom: 5px; }
        .login-card p { color: #e2e8f0; font-size: 0.85rem; }

        /* Styling Input Form - Lebih Ramping */
        .form-label { font-weight: 500; color: #f8fafc; font-size: 0.9rem; margin-bottom: 5px;}
        .input-group-text {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-right: none;
            color: white;
            border-radius: 10px 0 0 10px;
            padding: 8px 12px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-left: none;
            color: white;
            border-radius: 0 10px 10px 0;
            padding: 8px 12px;
            font-size: 0.9rem;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            box-shadow: none;
            border-color: rgba(255, 255, 255, 0.5);
        }

        /* Tombol Login - Lebih Ramping */
        .btn-login {
            background: #0d6efd;
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            transition: 0.3s;
        }
        .btn-login:hover { 
            background: #0b5ed7; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4); 
        }

        /* Kotak Info Akun */
        .info-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px dashed rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 8px;
            margin-top: 15px;
            text-align: center;
            font-size: 0.75rem;
        }
        .info-box b { color: #00d2ff; }

        /* Link Kembali */
        .link-back {
            display: inline-block;
            margin-top: 15px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .link-back:hover { color: white; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-3">
            <!-- LOGO -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 75px; width: 75px; object-fit: contain; background-color: white; padding: 5px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
            
            <!-- TEKS BRANDING DISESUAIKAN -->
            <h4 style="font-weight: 300;">
                Lab <span style="font-weight: 700; color: #00d2ff;">Inventory</span>
            </h4>
            
            <p class="mb-0">Laboratorium Komputer Kampus</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-1 px-2 mb-3" style="font-size: 0.8rem; background: rgba(220, 53, 69, 0.8); border: none; color: white; border-radius: 8px;">
                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.action') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-login mb-1">
                Login <i class="bi bi-box-arrow-in-right ms-1"></i>
            </button>
        </form>

        <div class="info-box">
            <!-- INFO AKUN YANG KAMU UBAH -->
            <div>User: <b>Ifolala@gmail.com</b> | Pass: <b>251011700436</b></div>
        </div>

        <!-- Menu Kembali ke Dashboard/Home -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="link-back">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Halaman Utama
            </a>
        </div>
    </div>

</body>
</html>