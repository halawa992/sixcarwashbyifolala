@extends('layouts.public')

@section('title', 'Tentang Kami - SIXCARWASH')

@section('content')
<!-- Header Banner -->
<div class="container mt-4 mt-md-5 mb-4 text-center">
    <div class="card-theme p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-absolute top-0 end-0 w-50 h-100 d-none d-md-block" style="background: linear-gradient(135deg, transparent 0%, rgba(13, 110, 253, 0.15) 100%); pointer-events: none;"></div>
        <h1 class="fw-bold mb-2 position-relative z-1">TENTANG KAMI</h1>
        <p class="mb-0 position-relative z-1 fs-5">Mengenal Lebih Dekat SIXCARWASH</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Section Sambutan -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10 text-center">
            <h2 class="fw-bold mb-4" style="color: #081426;">Lebih dari Sekadar Tempat Cuci Kendaraan</h2>
            <p class="text-muted" style="line-height: 1.8; font-size: 1.1rem;">
                SIXCARWASH didirikan dengan satu tujuan: memberikan pengalaman perawatan kendaraan terbaik yang pernah Anda rasakan. Kami memadukan layanan cuci dan salon berkualitas tinggi dengan kenyamanan fasilitas Cafe & Resto yang estetik. Bagi kami, menunggu kendaraan Anda selesai bukanlah waktu yang membosankan, melainkan waktu untuk bersantai.
            </p>
        </div>
    </div>

    <!-- Section Kontak & Peta -->
    <div class="row g-4 mb-5">
        <!-- Kolom Kiri: Info Kontak -->
        <div class="col-lg-5">
            <div class="card-theme p-4 p-md-5 h-100">
                <h3 class="fw-bold mb-4">Hubungi Kami</h3>
                
                <!-- Alamat -->
                <div class="d-flex mb-4">
                    <div class="me-3 fs-4 text-info"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Alamat Lengkap</h6>
                        <p class="mb-0 text-light opacity-75" style="font-size: 0.95rem;">Jl. Pajajaran No. 36, Pamulang Barat, Kec. Pamulang, Kota Tangerang Selatan, Banten 15417 (Area Pacuan Kuda)</p>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="d-flex mb-4">
                    <div class="me-3 fs-4 text-info"><i class="bi bi-whatsapp"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">WhatsApp</h6>
                        <p class="mb-0 text-light opacity-75" style="font-size: 0.95rem;">+62 823-7451-4561</p>
                    </div>
                </div>

                <!-- Instagram -->
                <div class="d-flex mb-3">
                    <div class="me-3 fs-4 text-info"><i class="bi bi-instagram"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Instagram</h6>
                        <a href="https://instagram.com/six_carwash" target="_blank" class="text-light opacity-75 text-decoration-none hover-info" style="font-size: 0.95rem;">
                            @six_carwash
                        </a>
                    </div>
                </div>

                <!-- TikTok -->
                <div class="d-flex mb-4">
                    <div class="me-3 fs-4 text-info"><i class="bi bi-tiktok"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">TikTok</h6>
                        <a href="https://www.tiktok.com/@six.carwash.pamul" target="_blank" class="text-light opacity-75 text-decoration-none hover-info" style="font-size: 0.95rem;">
                            @six.carwash.pamul
                        </a>
                    </div>
                </div>

                <!-- Jam Operasional -->
                <div class="d-flex mb-0">
                    <div class="me-3 fs-4 text-info"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Jam Operasional</h6>
                        <p class="mb-0 text-light opacity-75" style="font-size: 0.95rem;">Buka Setiap Hari<br>24 Jam</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Google Maps -->
        <div class="col-lg-7">
            <div class="card-theme p-2 h-100">
                <iframe 
                    src="https://maps.google.com/maps?q=Jl.%20Pajajaran%20No.%2036,%20Pamulang%20Barat,%20Kecamatan%20Pamulang,%20Kota%20Tangerang%20Selatan,%20Banten%2015417&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="100%" 
                    style="border:0; border-radius: 15px; min-height: 350px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Section Ajakan / CTA -->
    <div class="text-center mt-5 pt-4">
        <h3 class="fw-bold mb-3" style="color: #081426;">Ada Pertanyaan atau Ingin Reservasi?</h3>
        <p class="text-muted mb-4">Tim kami siap membantu Anda. Silakan hubungi kami melalui WhatsApp.</p>
        <a href="https://wa.me/6282374514561?text=Halo%20Admin%20SIXCARWASH,%20saya%20ingin%20bertanya%20mengenai%20layanan." target="_blank" class="btn btn-success btn-lg px-5 py-3 fw-bold shadow" style="border-radius: 15px;">
            <i class="bi bi-whatsapp me-2"></i> Chat Admin Sekarang
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Efek hover untuk link sosmed */
    .hover-info:hover {
        color: #00d2ff !important;
    }
</style>
@endpush