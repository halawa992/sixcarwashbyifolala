@extends('layouts.public')

@section('title', 'Project & Portofolio - SIXCARWASH')

@section('content')
<!-- Header Banner -->
<div class="container mt-4 mt-md-5 mb-4 text-center">
    <div class="card-theme p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-absolute top-0 end-0 w-50 h-100 d-none d-md-block" style="background: linear-gradient(135deg, transparent 0%, rgba(13, 110, 253, 0.15) 100%); pointer-events: none;"></div>
        <h1 class="fw-bold mb-2 position-relative z-1">GALERI PROJECT</h1>
        <p class="mb-0 position-relative z-1 fs-5">Bukti Nyata Kualitas Perawatan SIXCARWASH</p>
    </div>
</div>

<div class="container pb-5">
    
    <!-- ========================================== -->
    <!-- SECTION 1: BEFORE & AFTER (TETAP HARDCODE) -->
    <!-- ========================================== -->
    <div class="text-center mt-4 mb-5">
        <h2 class="fw-bold" style="color: #081426;">Before & After</h2>
        <p class="text-muted">Lihat perubahan nyata pada kendaraan pelanggan kami</p>
    </div>

    <div class="row justify-content-center mb-5 g-4">
        <!-- Project 1: Detailing Mesin -->
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="card-theme p-3 p-md-4 h-100 shadow-lg">
                <div class="row g-3 mb-4">
                    <div class="col-md-6 position-relative">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 z-1 fs-6">SEBELUM</span>
                        <img src="{{ asset('images/project/before-mesin.jpg') }}" class="img-fluid rounded-3 w-100" alt="Before Mesin" style="height: 300px; object-fit: contain; background-color: #000;">
                    </div>
                    <div class="col-md-6 position-relative">
                        <span class="badge bg-success position-absolute top-0 start-0 m-3 z-1 fs-6">SESUDAH</span>
                        <img src="{{ asset('images/project/after-mesin.jpg') }}" class="img-fluid rounded-3 w-100" alt="After Mesin" style="height: 300px; object-fit: contain; background-color: #000;">
                    </div>
                </div>
                <h3 class="fw-bold mb-3 text-center text-white">Detailing Mesin (Engine Wash)</h3>
                <p class="mb-0 text-center text-light px-md-4" style="font-size: 1rem; line-height: 1.8; opacity: 0.8;">
                    Pembersihan ruang mesin secara menyeluruh dari debu, cipratan oli, dan kotoran membandel menggunakan cairan khusus yang aman.
                </p>
            </div>
        </div>
    </div>

    <!-- Project 2, 3, 4: Foto Gabungan (Before & After dalam 1 gambar) -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card-theme p-3 h-100">
                <img src="{{ asset('images/project/jamur-kaca.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" alt="Jamur Kaca" style="height: 350px; object-fit: contain; background-color: #000;">
                <h5 class="fw-bold text-center text-white">Jamur Kaca Treatment</h5>
                <p class="text-center text-light mb-0" style="font-size: 0.9rem; opacity: 0.8;">Menghilangkan jamur dan noda air membandel pada kaca.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-theme p-3 h-100">
                <img src="{{ asset('images/project/cuci-motor.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" alt="Cuci Motor" style="height: 350px; object-fit: contain; background-color: #000;">
                <h5 class="fw-bold text-center text-white">Cuci Motor Premium</h5>
                <p class="text-center text-light mb-0" style="font-size: 0.9rem; opacity: 0.8;">Pencucian detail pada sela-sela bodi dan shockbreaker.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-theme p-3 h-100">
                <img src="{{ asset('images/project/cuci-mobil.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" alt="Cuci Mobil" style="height: 350px; object-fit: contain; background-color: #000;">
                <h5 class="fw-bold text-center text-white">Cuci Mobil Menyeluruh</h5>
                <p class="text-center text-light mb-0" style="font-size: 0.9rem; opacity: 0.8;">Pencucian bodi hingga ke bagian bawah, mengembalikan kilau cat.</p>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SECTION 2: GALERI DINAMIS (DARI ADMIN)     -->
    <!-- ========================================== -->
    <div class="text-center mt-5 mb-4 pt-4">
        <h2 class="fw-bold" style="color: #081426;">Galeri Hasil Pengerjaan</h2>
        <p class="text-muted">Kepuasan pelanggan adalah prioritas kami</p>
    </div>

    <div class="row g-4 mb-5">
        @forelse($galleries as $gallery)
            <div class="col-md-4">
                <div class="card-theme p-2">
                    <!-- Mengambil gambar dari folder storage -->
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid rounded-3 w-100" alt="{{ $gallery->title }}" style="height: 250px; object-fit: cover;">
                    <div class="p-3 text-center">
                        <h6 class="fw-bold mb-0 text-white">{{ $gallery->title }}</h6>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">
                <p>Belum ada foto galeri yang diunggah oleh Admin.</p>
            </div>
        @endforelse
    </div>

    <!-- Ajakan / CTA -->
    <div class="text-center mt-5 pt-5 border-top border-secondary">
        <h3 class="fw-bold mb-3" style="color: #081426;">Ingin Kendaraan Anda Terlihat Seperti Baru Lagi?</h3>
        <a href="{{ route('steam') }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold shadow" style="border-radius: 15px;">
            Pesan Layanan Sekarang <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</div>
@endsection