<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIXCARWASH</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        /* 1. Background & Efek Blur */
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-color: #081426;
        }

        body::before {
            content: '';
            position: absolute;
            top: -10px; left: -10px; right: -10px; bottom: -10px;
            background-image: url('{{ asset('images/cafe/suasana-cafe6.jpg') }}');
            background-size: cover;
            background-position: center;
            filter: blur(6px); /* Blur latar belakang */
            z-index: -2;
        }

        /* Overlay Gelap */
        body::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(8, 20, 38, 0.6);
            z-index: -1;
        }

        /* 2. Card Landscape (Diperkecil) */
        .login-card {
            width: 100%;
            max-width: 650px; /* Dikurangi dari 800px agar lebih pas */
            background: rgba(15, 30, 55, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            color: white;
            margin: 20px; /* Jarak aman dari tepi layar */
        }

        /* Kolom Kiri: Branding */
        .branding-side {
            background: rgba(255, 255, 255, 0.05);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        /* Kolom Kanan: Form */
        .form-side {
            padding: 30px 40px;
        }

        /* Logo & Judul */
        .logo-container img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            background-color: white;
            padding: 8px;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .branding-side h2 { font-weight: 700; font-size: 1.5rem; letter-spacing: 1px; }
        .branding-side p { font-size: 0.85rem; color: #a0a5b1; }

        /* Styling Input */
        .form-label { font-size: 0.85rem; color: #e0e0e0; margin-bottom: 5px; }
        .input-group-text {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-right: none;
            border-radius: 8px 0 0 8px;
            color: #00d2ff;
            padding: 10px 15px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: none;
            border-radius: 0 8px 8px 0;
            color: white;
            padding: 10px 15px;
            font-size: 0.9rem;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.5); }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: none;
            border: 1px solid rgba(13, 110, 253, 0.8);
        }

        /* Tombol Login */
        .btn-login {
            background: #0d6efd;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 5px;
        }
        .btn-login:hover {
            background: #0b5ed7;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.6);
        }

        /* Info Akun */
        .info-akun {
            background: rgba(0, 0, 0, 0.25);
            border: 1px dashed rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 10px;
            margin-top: 15px;
            text-align: center;
            font-size: 0.75rem;
            color: #a0a5b1;
        }
        .info-akun span { color: #00d2ff; font-weight: 600; }

        /* Link & Footer */
        .link-back { color: #00d2ff; text-decoration: none; font-size: 0.8rem; transition: 0.3s; }
        .link-back:hover { color: white; }
        .card-footer-text { text-align: center; margin-top: 15px; font-size: 0.7rem; color: #888; }

        /* 3. RESPONSIVE UNTUK HP (Ukuran < 768px) */
        @media (max-width: 768px) {
            .branding-side { 
                display: none; /* Sembunyikan logo besar di HP */
            }
            .form-side { 
                padding: 25px 20px; /* Jarak dalam form dirapatkan */
            }
            .login-card {
                max-width: 90%; /* Lebar card mengikuti layar HP */
                margin: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="row g-0">
            
            <!-- Kolom Kiri: Branding (Hanya muncul di Laptop/PC) -->
            <div class="col-md-5 branding-side">
                <div class="logo-container">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SIXCARWASH">
                </div>
                <h2>SIXCARWASH</h2>
                <p class="mb-0">Sistem Informasi Terpadu<br>Perawatan Kendaraan & Cafe</p>
            </div>

            <!-- Kolom Kanan: Form Login (Selalu muncul) -->
            <div class="col-md-7 form-side">
                
                <!-- Di HP, karena branding kiri hilang, kita tambahin logo kecil di atas form -->
                <div class="text-center d-md-none mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 50px; background: white; padding: 5px; border-radius: 10px;">
                    <h4 class="fw-bold mt-2 text-white">SIXCARWASH</h4>
                </div>

                <h3 class="fw-bold mb-4 d-none d-md-block">Panel Admin</h3>

                <!-- Pesan Error -->
                @if (session('error'))
                    <div class="alert alert-danger py-2" style="font-size: 0.8rem; border-radius: 8px;">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger py-2" style="font-size: 0.8rem; border-radius: 8px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf
                    
                    <!-- Input Email -->
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sixcarwash.com" required autofocus>
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                        <i class="bi bi-box-arrow-in-right me-2"></i> MASUK
                    </button>
                </form>

                <!-- Info Akun untuk Dosen -->
                <div class="info-akun">
                    <div>Email: <span>alanhalawa0909@gmail.com</span></div>
                    <div>Password: <span>251011700436</span></div>
                </div>

                <!-- Link Kembali & Copyright -->
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="link-back">
                        <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Home
                    </a>
                </div>
                <div class="card-footer-text">
                    &copy; {{ date('Y') }} SIXCARWASH<br>
                   Rekayasa Web.By.Ifolala Halawa
                </div>
            </div>

        </div>
    </div>

</body>
</html>