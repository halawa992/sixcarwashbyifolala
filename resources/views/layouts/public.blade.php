<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIXCARWASH - Premium Car Wash & Cafe</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f4f7f6;
            position: relative;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Background Abstrak */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            z-index: -1;
            border-radius: 50%;
            filter: blur(80px);
        }
        body::before { top: 10%; left: -100px; background: rgba(13, 110, 253, 0.15); }
        body::after { bottom: 10%; right: -100px; background: rgba(0, 210, 255, 0.15); }
        
        /* Navbar */
        .navbar-custom {
            background: #081426;
            padding: 10px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        @media (min-width: 992px) {
            .navbar-custom { padding: 15px 0; }
        }

        .navbar-logo {
            height: 40px; width: 40px; object-fit: cover; border-radius: 10px;
            background-color: white; padding: 3px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            margin-right: 10px;
        }

        .brand-text {
            color: white; font-weight: 700; font-size: 1.3rem; letter-spacing: 1px; margin-top: 2px;
        }
        @media (min-width: 992px) {
            .brand-text { font-size: 1.5rem; }
        }
        .brand-text span { color: #0d6efd; }

        .navbar-custom .nav-link { 
            color: #e0e0e0; font-weight: 500; margin: 5px 10px; transition: 0.3s; position: relative;
        }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: #ffffff; }
        .navbar-custom .nav-link.active::after {
            content: ''; position: absolute; bottom: 0; left: 10px; right: 10px;
            height: 2px; background: #00d2ff; border-radius: 2px;
        }
        
        .btn-admin { 
            border: 2px solid #0d6efd; color: #0d6efd; font-weight: 600;
            border-radius: 30px; padding: 6px 25px; transition: 0.3s; 
        }
        .btn-admin:hover { background-color: #0d6efd; color: white; box-shadow: 0 0 15px rgba(13, 110, 253, 0.5); }
        
        .dropdown-menu {
            background: #ffffff; border: none; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .dropdown-item:hover { background-color: #f0f8ff; color: #0d6efd; }

        /* Tema Card Khas SIXCARWASH */
        .card-theme {
            background: #081426;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            color: white;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .card-theme:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(13, 110, 253, 0.2);
            border-color: rgba(13, 110, 253, 0.4);
        }
        .card-theme h1, .card-theme h2, .card-theme h3, .card-theme h4, .card-theme h5 { color: #ffffff; }
        .card-theme p, .card-theme li, .card-theme span { color: #a0a5b1; }
        .card-theme .icon-box {
            background: rgba(13, 110, 253, 0.1); color: #00d2ff; width: 60px; height: 60px;
            border-radius: 15px; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 1rem;
        }

        /* FOOTER STYLING (Diperkecil & Dirapikan) */
        .footer-custom {
            background-color: #040a14;
            color: #a0a5b1;
            padding: 40px 0 15px 0; /* Padding atas dikurangi dari 60px */
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .footer-custom h5 {
            color: white; font-weight: 600; margin-bottom: 15px; font-size: 1rem; /* Ukuran judul diperkecil */
        }
        .footer-custom p { font-size: 0.85rem; line-height: 1.7; margin-bottom: 10px; }
        .footer-custom ul { list-style: none; padding-left: 0; margin-bottom: 0; }
        .footer-custom ul li { margin-bottom: 8px; }
        .footer-custom ul li a, .footer-custom ul li span {
            color: #a0a5b1; text-decoration: none; transition: 0.3s; font-size: 0.85rem; /* Teks diperkecil */
        }
        .footer-custom ul li a:hover { color: #00d2ff; padding-left: 5px; }
        
        .footer-custom .social-icons a {
            display: inline-flex; align-items: center; justify-content: center;
            width: 30px; height: 30px; background: rgba(255,255,255,0.05); /* Ikon sosmed diperkecil */
            color: white; border-radius: 50%; margin-right: 8px; transition: 0.3s; font-size: 0.85rem;
        }
        .footer-custom .social-icons a:hover {
            background: #0d6efd; transform: translateY(-3px);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.05);
            margin-top: 25px; padding-top: 15px; text-align: center; font-size: 0.75rem; /* Teks copyright diperkecil */
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SIXCARWASH" class="navbar-logo">
                <div class="brand-text">SIX<span>CARWASH</span></div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profile</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Layanan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('cafe') }}"><i class="bi bi-cup-hot me-2"></i> Cafe & Resto</a></li>
                            <li><a class="dropdown-item" href="{{ route('steam') }}"><i class="bi bi-car-front me-2"></i> Steam Cuci</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('project') ? 'active' : '' }}" href="{{ route('project') }}">Project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item mt-3 mt-lg-0 ms-lg-4 mb-3 mb-lg-0">
                        <a class="btn btn-admin" href="{{ route('login') }}">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <!-- Ditambahkan pb-5 agar semua halaman otomatis punya jarak aman dengan footer -->
    <main class="flex-grow-1 pb-5">
        @yield('content')
    </main>

    <!-- Footer Profesional (Ringkas) -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row g-4">
                <!-- Kolom 1: Brand -->
                <div class="col-lg-4 col-md-6">
                    <a class="d-flex align-items-center text-decoration-none mb-3" href="{{ route('home') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo SIXCARWASH" class="navbar-logo" style="height: 30px; width: 30px; background: white;">
                        <span class="brand-text ms-2" style="font-size: 1.2rem;">SIX<span>CARWASH</span></span>
                    </a>
                    <p>Solusi perawatan kendaraan premium dengan fasilitas Cafe & Resto yang estetik dan nyaman. Kendaraan bersih, Anda pun rileks.</p>
                    <div class="social-icons mt-3">
                        <a href="https://instagram.com/six_carwash" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/6282374514561" target="_blank"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://www.tiktok.com/@six.carwash.pamul" target="_blank"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div class="col-lg-2 col-md-6">
                    <h5>Tautan Cepat</h5>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('profile') }}">Profil Perusahaan</a></li>
                        <li><a href="{{ route('cafe') }}">Layanan Cafe</a></li>
                        <li><a href="{{ route('steam') }}">Layanan Steam</a></li>
                        <li><a href="{{ route('project') }}">Galeri Project</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div class="col-lg-6 col-md-12">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="d-flex mb-2">
                            <i class="bi bi-geo-alt-fill text-primary mt-1 me-2"></i>
                            <span>Jl. Pajajaran No. 36, Pamulang Barat, Kec. Pamulang, Kota Tangerang Selatan, Banten 15417 (Area Pacuan Kuda)</span>
                        </li>
                        <li class="d-flex mb-2">
                            <i class="bi bi-whatsapp text-primary mt-1 me-2"></i>
                            <span>+62 823-7451-4561</span>
                        </li>
                        <li class="d-flex">
                            <i class="bi bi-clock-fill text-primary mt-1 me-2"></i>
                            <span>Buka Setiap Hari 24 Jam</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p class="mb-0">&copy; {{ date('Y') }} Sixcarwash Web by Ifolala Halawa</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>