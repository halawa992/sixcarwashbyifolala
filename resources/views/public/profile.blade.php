@extends('layouts.public')

@section('title', 'Profil Perusahaan - SIXCARWASH')

@section('content')
<!-- Header Section -->
<div class="container mt-4 mt-md-5 mb-4 text-center">
    <div class="card-theme p-4 p-md-5">
        <h1 class="fw-bold mb-0">PROFIL PERUSAHAAN</h1>
        <p class="mb-0 mt-2">Mengenal Lebih Dekat SIXCARWASH</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Tentang Kami Section -->
    <div class="row align-items-center mb-5 g-4">
        <div class="col-lg-6 d-flex justify-content-center">
            <!-- PERUBAHAN: Container card-theme dihilangkan, langsung pakai img -->
            <img src="{{ asset('images/logo.png') }}" 
                 alt="Tentang SIXCARWASH" 
                 class="img-fluid" 
                 style="object-fit: contain; max-height: 400px; width: 100%; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); background-color: transparent;">
        </div>
        <div class="col-lg-6 ps-lg-5 mt-4 mt-lg-0">
            <h6 class="text-primary fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Tentang Kami</h6>
            <h2 class="fw-bold mb-4" style="color: #081426;">SIXCARWASH: Lebih dari Sekadar Tempat Cuci Kendaraan</h2>
            <p class="text-muted" style="line-height: 1.8;">
                Berdiri sejak tahun 2020, <b>SIXCARWASH</b> berawal dari kecintaan kami terhadap dunia otomotif dan keinginan untuk memberikan pengalaman perawatan kendaraan yang berbeda. Kami menyadari bahwa mencuci kendaraan seringkali menjadi aktivitas yang membosankan dan melelahkan.
            </p>
            <p class="text-muted" style="line-height: 1.8;">
                Oleh karena itu, kami menghadirkan konsep <i>One-Stop Automotive & Lifestyle</i>. Tidak hanya memberikan layanan cuci dan perawatan kendaraan dengan standar kualitas tertinggi, kami juga menyediakan <b>Cafe & Resto yang estetik</b> dengan fasilitas ruang tunggu ber-AC.
            </p>
            <div class="mt-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>
                    <span class="fw-semibold text-secondary">Peralatan Cuci Modern & Waterless Wash</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>
                    <span class="fw-semibold text-secondary">Ruang Tunggu Ber-AC & Cafe Estetik</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-primary fs-5 me-3"></i>
                    <span class="fw-semibold text-secondary">Pengerjaan Cepat & Dikerjakan oleh Ahli</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Visi & Misi Section dengan Tema Card Gelap -->
    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="card-theme p-4 p-md-5 h-100">
                <div class="icon-box">
                    <i class="bi bi-eye"></i>
                </div>
                <h4 class="fw-bold mb-3">Visi Kami</h4>
                <p class="mb-0" style="line-height: 1.8;">
                    Menjadi pusat perawatan kendaraan terdepan yang memberikan pengalaman terbaik bagi pelanggan, dengan mengedepankan kualitas layanan, kenyamanan, dan inovasi di setiap aspeknya.
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-theme p-4 p-md-5 h-100">
                <div class="icon-box">
                    <i class="bi bi-bullseye"></i>
                </div>
                <h4 class="fw-bold mb-3">Misi Kami</h4>
                <ul class="mb-0 ps-3" style="line-height: 2;">
                    <li>Memberikan layanan cuci dan perawatan kendaraan berkualitas tinggi.</li>
                    <li>Menyediakan fasilitas ruang tunggu dan cafe yang nyaman dan higienis.</li>
                    <li>Membangun tim profesional yang berdedikasi dan ramah.</li>
                    <li>Terus berinovasi dalam pelayanan dan teknologi otomotif.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection