@extends('layouts.public')

@section('title', 'Cafe & Resto - SIXCARWASH')

@section('content')
<!-- Header Banner -->
<div class="container mt-4 mt-md-5 mb-4 text-center">
    <div class="card-theme p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-absolute top-0 end-0 w-50 h-100 d-none d-md-block" style="background: linear-gradient(135deg, transparent 0%, rgba(13, 110, 253, 0.15) 100%); pointer-events: none;"></div>
        <h1 class="fw-bold mb-2 position-relative z-1">CAFE & RESTO</h1>
        <p class="mb-0 position-relative z-1 fs-5">Temani Waktu Tunggu Anda dengan Suasana yang Estetik dan Nyaman</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Section Suasana Cafe (Carousel Slider 7 Gambar) -->
    <div class="row mb-5">
        <div class="col-12">
            <h5 class="text-primary fw-bold mb-3"><i class="bi bi-images me-2"></i>Suasana Cafe Kami</h5>
            <div id="cafeCarousel" class="carousel slide card-theme p-2" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner rounded-4">
                    <div class="carousel-item active">
                        <img src="{{ asset('images/cafe/suasana-cafe1.jpg') }}" class="d-block w-100" alt="Suasana Cafe 1" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe2.jpg') }}" class="d-block w-100" alt="Suasana Cafe 2" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe3.jpg') }}" class="d-block w-100" alt="Suasana Cafe 3" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe4.jpg') }}" class="d-block w-100" alt="Suasana Cafe 4" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe5.jpg') }}" class="d-block w-100" alt="Suasana Cafe 5" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe6.jpg') }}" class="d-block w-100" alt="Suasana Cafe 6" style="height: 400px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe7.jpg') }}" class="d-block w-100" alt="Suasana Cafe 7" style="height: 400px; object-fit: cover;">
                    </div>
                     <div class="carousel-item">
                        <img src="{{ asset('images/cafe/suasana-cafe8.jpg') }}" class="d-block w-100" alt="Suasana Cafe 8" style="height: 400px; object-fit: cover;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#cafeCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 20px;"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#cafeCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 20px;"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Section Menu Favorit -->
    <div class="text-center mt-5 mb-4">
        <h2 class="fw-bold" style="color: #081426;">Pilihan Menu Kami</h2>
        <p class="text-muted">Nikmati hidangan lezat yang disiapkan khusus untuk Anda</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Card Menu Minuman -->
        <div class="col-12 col-md-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/cafe/menu-cafe-minuman.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Menu Minuman" style="height: 250px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Aneka Minuman</h4>
                <p class="text-info fw-semibold mb-3 flex-grow-1">Kopi, Teh, & Mocktail Segar</p>
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalMinuman">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Menu Makanan -->
        <div class="col-12 col-md-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/cafe/menu-cafe-makanan.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Menu Makanan" style="height: 250px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Aneka Makanan</h4>
                <p class="text-info fw-semibold mb-3 flex-grow-1">Menu Utama & Camilan Berat</p>
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalMakanan">
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Card Menu Dessert -->
        <div class="col-12 col-md-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/cafe/dessert.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Dessert" style="height: 250px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Dessert Spesial</h4>
                <p class="text-info fw-semibold mb-3 flex-grow-1">Kue & Manis-manis Penutup</p>
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalDessert">
                    Lihat Detail
                </button>
            </div>
        </div>
    </div>

    <!-- Section Paket Spesial (Gambar free.jpeg) -->
    <div class="row align-items-center mt-5 pt-4 g-4">
        <div class="col-lg-6">
            <div class="card-theme p-2">
                <img src="{{ asset('images/cafe/free.jpeg') }}" 
                     alt="Paket Spesial SIXCARWASH" 
                     class="img-fluid rounded-4 w-100" 
                     style="object-fit: cover; max-height: 400px;">
            </div>
        </div>
        <div class="col-lg-6 ps-lg-5">
            <span class="badge bg-danger mb-3 px-3 py-2 fs-6">PROMO SPESIAL</span>
            <h2 class="fw-bold mb-4" style="color: #081426;">Paket Jamur Kaca, Cuci Mobil & Fogging Kabin</h2>
            <p class="text-muted" style="line-height: 1.8;">
                Dapatkan pengalaman berkendara yang lebih sehat dan nyaman. Kami menyediakan paket perawatan khusus yang meliputi:
            </p>
            <ul class="text-muted mb-4" style="line-height: 2;">
                <li><b>Jamur Kaca:</b> Membersihkan kaca dari jamur dan air hujan membandel.</li>
                <li><b>Engine Wash:</b> Membersihkan area mesin dengan aman.</li>
                <li><b>Cuci Mobil Premium:</b> Pencucian bodi hingga mengkilap.</li>
                <li><b>Fogging Kabin:</b> Membasmi bakteri dan memberikan aroma segar di dalam kabin.</li>
            </ul>
            <a href="{{ route('steam') }}" class="btn btn-primary btn-lg px-4 py-2" style="border-radius: 10px;">
                Lihat Detail Paket <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL UNTUK LIHAT DETAIL MENU (POP-UP)     -->
<!-- ========================================== -->

<!-- Modal Minuman -->
<div class="modal fade" id="modalMinuman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Menu Minuman</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <!-- PERBAIKAN GAMBAR: max-height dan object-fit agar tidak terlalu besar -->
                <img src="{{ asset('images/cafe/menu-cafe-minuman.jpg') }}" class="img-fluid rounded-3" alt="Menu Minuman Full" style="max-height: 70vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Makanan -->
<div class="modal fade" id="modalMakanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Menu Makanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/cafe/menu-cafe-makanan.jpg') }}" class="img-fluid rounded-3" alt="Menu Makanan Full" style="max-height: 70vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Dessert -->
<div class="modal fade" id="modalDessert" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Dessert Spesial</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/cafe/dessert.jpg') }}" class="img-fluid rounded-3" alt="Dessert Full" style="max-height: 70vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

@endsection