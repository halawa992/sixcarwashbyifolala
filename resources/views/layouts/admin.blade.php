<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIXCARWASH - Admin Panel</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        body { 
            background-color: #f4f7f9; 
            overflow-x: hidden; 
        }
        
        /* Styling Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #081426; /* Navy Gelap */
            color: white;
            transition: all 0.3s;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        /* HEADER SIDEBAR (Logo + Teks) */
        .sidebar-brand {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            text-decoration: none;
        }
        .sidebar-brand img {
            height: 35px;
            width: 35px;
            object-fit: contain;
            background-color: white;
            padding: 3px;
            border-radius: 8px;
            margin-right: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .sidebar-brand h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: white;
        }

        .sidebar .nav-link {
            color: #a0a5b1;
            padding: 12px 20px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.05);
            border-left: 4px solid #0d6efd; /* Garis biru aktif */
        }
        .sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        
        /* Sub-menu Styling */
        .sidebar .collapse .nav-link {
            padding-left: 50px;
            font-size: 0.85rem;
        }
        
        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Topbar (Efek Kaca) */
        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.5);
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .sidebar.show { transform: translateX(0); }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        
        <!-- Logo & Brand -->
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h4>SIX<span class="text-primary">CARWASH</span></h4>
        </a>
        
        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuCatatan" role="button">
                    <i class="bi bi-journal-text"></i> Catatan <i class="bi bi-chevron-down float-end" style="font-size: 0.8rem; margin-top: 5px;"></i>
                </a>
                <div class="collapse" id="menuCatatan">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.cafe-sales.index') }}">Penjualan Cafe</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.unit-records.index') }}">Catatan Unit</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuLaporan" role="button">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan <i class="bi bi-chevron-down float-end" style="font-size: 0.8rem; margin-top: 5px;"></i>
                </a>
                <div class="collapse" id="menuLaporan">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.cafe') }}">Laporan Cafe</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.steam') }}">Laporan Steam</a></li>
                    </ul>
                </div>
            </li>

            <!-- MENU GALERI BARU -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}">
                    <i class="bi bi-images"></i> Galeri
                </a>
            </li>

            <!-- MENU KELOLA USER -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i> Kelola User
                </a>
            </li>
        </ul>
        
        <!-- Tombol Logout -->
        <div class="position-absolute bottom-0 w-100 p-3" style="background: #081426;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center">
                <!-- Tombol Toggle untuk Mobile -->
                <button class="btn btn-light d-lg-none me-3 shadow-sm" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold" style="color: #081426;">@yield('title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted d-none d-md-block">Halo, <b>{{ Auth::user()->name }}</b></span>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D6EFD&color=fff" class="rounded-circle shadow-sm" width="40" alt="Profile">
            </div>
        </div>

        <!-- Tempat Konten -->
        @yield('content')

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>