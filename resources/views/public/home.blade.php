@extends('layouts.public')

@section('title', 'Home - SIXCARWASH')

@section('content')
<div class="container mt-4 mt-md-5 mb-5 pb-4">
    <!-- Hero Card Utama -->
    <div class="row align-items-center p-4 p-md-4 rounded-4 rounded-md-5 shadow-lg position-relative overflow-hidden" 
         style="background: #081426;">
        
        <!-- Efek Gradasi Cahaya di Pojok Kanan Atas -->
        <div class="position-absolute top-0 end-0 w-50 h-100 d-none d-md-block" 
             style="background: linear-gradient(135deg, transparent 0%, rgba(13, 110, 253, 0.15) 100%); pointer-events: none;">
        </div>
        
        <!-- Bagian Kiri: Teks -->
        <div class="col-lg-6 mb-4 mb-lg-0 position-relative z-1">
            <div class="d-flex align-items-center mb-3">
                <div style="width: 30px; height: 2px; background-color: #00d2ff; margin-right: 10px;"></div>
                <h6 class="text-info fw-bold mb-0" style="letter-spacing: 2px; font-size: 0.8rem;">CARWASH & VEHICLE CARE</h6>
            </div>
            
            <h1 class="display-5 display-md-3 fw-bold mb-3 text-white" style="font-family: 'Poppins', sans-serif;">
                SIX<span style="color: #0d6efd;">CARWASH</span>
            </h1>
            
            <h4 class="fs-5 fs-md-4 fw-light mb-4 text-white" style="line-height: 1.5;">Solusi Perawatan Kendaraan Bersih, Nyaman, dan Berkualitas.</h4>
            
            <p class="mb-4 mb-md-4" style="color: #a0a5b1; line-height: 1.6; font-size: 0.95rem;">
                Kami menyediakan berbagai layanan pencucian dan perawatan kendaraan untuk menjaga kendaraan Anda tetap bersih, nyaman, dan terlihat lebih terawat. Nikmati juga suasana cafe yang estetik dan ber-AC saat menunggu kendaraan Anda.
            </p>
            
            <div class="d-grid gap-2 d-md-flex flex-md-row gap-md-3">
                <a href="{{ route('steam') }}" class="btn btn-primary btn-lg px-4 py-2 fw-semibold shadow" style="border-radius: 10px;">
                    Lihat Layanan <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline-info btn-lg px-4 py-2 fw-semibold" style="border-radius: 10px; color: #00d2ff; border-width: 2px;">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <!-- Bagian Kanan: Gambar Carousel Pilihan (Slide 3 Detik) -->
        <div class="col-lg-6 text-center position-relative z-1 mt-3 mt-lg-0">
            
            <div id="heroCarousel" class="carousel slide shadow-lg" data-bs-ride="carousel" data-bs-interval="3000" style="border-radius: 15px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                <div class="carousel-inner">
                    
                    <!-- 1. Foto SUV Hitam -->
                    <div class="carousel-item active">
                        <img src="{{ asset('images/project/gallery-suv.jpg') }}" class="d-block w-100" alt="Gallery SUV" style="height: 350px; object-fit: cover;">
                    </div>
                    
                    <!-- 2. Foto Cuci Mobil -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/project/cuci-mobil1.jpg') }}" class="d-block w-100" alt="Cuci Mobil" style="height: 350px; object-fit: cover;">
                    </div>
                    
                    <!-- 3. Foto Body Mobil Kinclong -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/project/gallery-body.jpg') }}" class="d-block w-100" alt="Gallery Body" style="height: 350px; object-fit: cover;">
                    </div>
                    
                    <!-- 4. Suasana Cafe 1 -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe1.jpg') }}" class="d-block w-100" alt="Suasana Cafe 1" style="height: 350px; object-fit: cover;">
                    </div>
                    
                    <!-- 5. Suasana Cafe 5 -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe5.jpg') }}" class="d-block w-100" alt="Suasana Cafe 5" style="height: 350px; object-fit: cover;">
                    </div>

                    <!-- 6. Suasana Cafe 3 -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe3.jpg') }}" class="d-block w-100" alt="Suasana Cafe 3" style="height: 350px; object-fit: cover;">
                    </div>

                    <!-- 7. Suasana Cafe 8 -->
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe8.jpg') }}" class="d-block w-100" alt="Suasana Cafe 8" style="height: 350px; object-fit: cover;">
                    </div>

                </div>
                <!-- Tombol Navigasi Kiri Kanan -->
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 20px;"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 20px;"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            
        </div>
    </div>
</div>
@endsection