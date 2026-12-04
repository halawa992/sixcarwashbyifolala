@extends('layouts.public')

@section('title', 'Steam Cuci - SIXCARWASH')

@section('content')
<!-- Header Banner -->
<div class="container mt-4 mt-md-5 mb-4 text-center">
    <div class="card-theme p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-absolute top-0 end-0 w-50 h-100 d-none d-md-block" style="background: linear-gradient(135deg, transparent 0%, rgba(13, 110, 253, 0.15) 100%); pointer-events: none;"></div>
        <h1 class="fw-bold mb-2 position-relative z-1">STEAM CUCI</h1>
        <p class="mb-0 position-relative z-1 fs-5">Perawatan Kendaraan Premium dengan Hasil Maksimal</p>
    </div>
</div>

<div class="container pb-5">
    
    <!-- Section Promo Spesial (Banner 40K) -->
    <div class="row align-items-center mb-5 g-4">
        <div class="col-lg-7">
            <div class="card-theme p-2">
                <img src="{{ asset('images/steam/promo-40k.jpg') }}" alt="Promo Cuci 40K" class="img-fluid rounded-4 w-100" style="object-fit: cover; max-height: 400px;">
            </div>
        </div>
        <div class="col-lg-5 ps-lg-4">
            <span class="badge bg-danger mb-3 px-3 py-2 fs-6">GARANSI CUCI KEMBALI</span>
            <h2 class="fw-bold mb-3" style="color: #081426;">Cuci Mobil Hanya 40K!</h2>
            <p class="text-muted" style="line-height: 1.8;">
                Dikerjakan menggunakan alat yang premium (Washmit, Snow Wash, Vacuum, Semir, dan Parfum). Jika ada bagian yang belum bersih, <b>kami cuci kembali secara GRATIS!</b>
            </p>
            <a href="#pricelist" class="btn btn-primary mt-2 px-4 py-2" style="border-radius: 10px;">Lihat Semua Harga</a>
        </div>
    </div>

    <!-- Section Kartu Member (BARU) -->
    <div class="row align-items-center mt-5 mb-5 g-4">
        <div class="col-lg-5 order-2 order-lg-1 ps-lg-4">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 fs-6">PROGRAM LOYALITAS</span>
            <h2 class="fw-bold mb-3" style="color: #081426;">Kartu Member SIXCARWASH</h2>
            <h4 class="text-primary fw-bold mb-3"><i class="bi bi-gift-fill me-2"></i>Cuci 6x Free 1x!</h4>
            <p class="text-muted" style="line-height: 1.8;">
                Khusus untuk Anda pelanggan setia, dapatkan keuntungan ekstra dengan mendaftar sebagai Member SIXCARWASH. Nikmati kemudahan dan potongan harga spesial setiap kali mencuci kendaraan Anda.
            </p>
            <ul class="text-muted mb-4" style="line-height: 2;">
                <li>Berlaku untuk semua jenis kendaraan (Mobil & Motor).</li>
                <li>Stamp (cap) setiap kali transaksi cuci.</li>
                <li>Setiap kelipatan 6x cuci, gratis 1x cuci selanjutnya.</li>
            </ul>
            <!-- Tombol Buka Modal Form -->
            <button class="btn btn-primary btn-lg px-4 py-3 fw-bold shadow" data-bs-toggle="modal" data-bs-target="#modalDaftarMember" style="border-radius: 10px;">
                Daftar Member Sekarang <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </div>
        <div class="col-lg-7 order-1 order-lg-2">
            <div class="card-theme p-2">
                <img src="{{ asset('images/steam/kartu-member.jpg') }}" alt="Kartu Member SIXCARWASH" class="img-fluid rounded-4 w-100" style="object-fit: cover; max-height: 400px;">
            </div>
        </div>
    </div>

    <!-- Section Layanan Premium (Grid) -->
    <div class="text-center mt-5 mb-4">
        <h2 class="fw-bold" style="color: #081426;">Layanan Perawatan Premium</h2>
        <p class="text-muted">Pilih perawatan terbaik sesuai kebutuhan kendaraan Anda</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- 1. Salon Mobil -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/steam/salon-mobil.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Salon Mobil" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Salon Mobil</h4>
                <p class="text-info fw-semibold mb-3">Mulai dari Rp 1.000.000</p>
                <p class="mb-3 flex-grow-1" style="font-size: 0.9rem;">Pengalaman perawatan premium interior & eksterior dengan produk internasional. Membuat mobil lebih awet, nyaman, dan selalu terlihat berkelas.</p>
                <button class="btn btn-outline-info w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#modalSalon">Lihat Detail</button>
            </div>
        </div>

        <!-- 2. Detailing Mesin -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/steam/detailing-mesin.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Detailing Mesin" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Detailing Mesin</h4>
                <p class="text-info fw-semibold mb-3">Rp 150.000</p>
                <p class="mb-3 flex-grow-1" style="font-size: 0.9rem;">Membersihkan ruang mesin dari debu, oli, dan kotoran membandel. Area mesin lebih rapi, terawat, dan bebas dari bau tidak sedap.</p>
                <button class="btn btn-outline-info w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#modalMesin">Lihat Detail</button>
            </div>
        </div>

        <!-- 3. Jamur Kaca -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/steam/jamur-kaca.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Jamur Kaca" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Jamur Kaca</h4>
                <p class="text-info fw-semibold mb-3">Rp 200.000</p>
                <p class="mb-3 flex-grow-1" style="font-size: 0.9rem;">Menghilangkan noda air dan jamur yang membandel pada kaca. Pandangan lebih jernih saat malam hari atau hujan, meningkatkan keselamatan.</p>
                <button class="btn btn-outline-info w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#modalJamur">Lihat Detail</button>
            </div>
        </div>

        <!-- 4. Sealant Wax -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/steam/sealant-wax.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Sealant Wax" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Sealant Wax</h4>
                <p class="text-info fw-semibold mb-3">Rp 125.000</p>
                <p class="mb-3 flex-grow-1" style="font-size: 0.9rem;">Lapisan perlindungan ekstra pada cat mobil. Warna tetap mengkilap lebih lama, melindungi dari debu, air hujan, dan paparan sinar matahari.</p>
                <button class="btn btn-outline-info w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#modalWax">Lihat Detail</button>
            </div>
        </div>

        <!-- 5. Fogging -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-theme h-100 p-3 d-flex flex-column">
                <img src="{{ asset('images/steam/fogging.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Fogging" style="height: 200px; object-fit: cover;">
                <h4 class="fw-bold mb-2">Fogging Kabin</h4>
                <p class="text-info fw-semibold mb-3">Rp 110.000</p>
                <p class="mb-3 flex-grow-1" style="font-size: 0.9rem;">Membasmi bakteri, kuman, dan jamur di dalam kabin serta saluran AC. Udara lebih segar, higienis, dan nyaman untuk penumpang.</p>
                <button class="btn btn-outline-info w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#modalFogging">Lihat Detail</button>
            </div>
        </div>
    </div>

    <!-- Section Pricelist & Banner (Lihat Daftar Harga) -->
    <div id="pricelist" class="row mt-5 pt-4 g-4">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold" style="color: #081426;">Daftar Harga Lengkap</h2>
            <p class="text-muted">Klik tombol di bawah untuk melihat detail harga dan paket bundling</p>
        </div>
        
        <div class="col-md-4">
            <div class="card-theme p-3 text-center">
                <img src="{{ asset('images/steam/pricelist-1.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Pricelist 1" style="height: 250px; object-fit: cover;">
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalPrice1">Lihat Pricelist 1</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-theme p-3 text-center">
                <img src="{{ asset('images/steam/pricelist-2.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Pricelist 2" style="height: 250px; object-fit: cover;">
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalPrice2">Lihat Pricelist 2</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-theme p-3 text-center">
                <img src="{{ asset('images/steam/infografis-harga.jpg') }}" class="img-fluid rounded-3 mb-3" alt="Infografis Harga" style="height: 250px; object-fit: cover;">
                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#modalPrice3">Lihat Infografis</button>
            </div>
        </div>
    </div>

</div>

<!-- ========================================== -->
<!-- MODAL DAFTAR MEMBER (FORM WA)              -->
<!-- ========================================== -->
<div class="modal fade" id="modalDaftarMember" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Formulir Pendaftaran Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-4" style="font-size: 0.9rem;">Silakan isi data diri Anda di bawah ini. Setelah menekan tombol kirim, Anda akan diarahkan ke WhatsApp Admin untuk proses aktivasi kartu member.</p>
                
                <div class="mb-3">
                    <label for="namaMember" class="form-label text-white">Nama Lengkap</label>
                    <input type="text" class="form-control" id="namaMember" placeholder="Masukkan nama Anda">
                </div>
                <div class="mb-3">
                    <label for="hpMember" class="form-label text-white">Nomor Handphone</label>
                    <input type="number" class="form-control" id="hpMember" placeholder="Contoh: 08123456789">
                </div>
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                <!-- Tombol ini memanggil fungsi JavaScript -->
                <button type="button" class="btn btn-success fw-bold" onclick="kirimWhatsApp()">Buat Sekarang <i class="bi bi-whatsapp ms-2"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL UNTUK LAYANAN PREMIUM                -->
<!-- ========================================== -->
<div class="modal fade" id="modalSalon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Salon Mobil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/salon-mobil.jpg') }}" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMesin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Detailing Mesin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/detailing-mesin.jpg') }}" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalJamur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Jamur Kaca</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/jamur-kaca.jpg') }}" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalWax" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Sealant Wax</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/sealant-wax.jpg') }}" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalFogging" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Fogging Kabin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/fogging.jpg') }}" class="img-fluid rounded-3" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL UNTUK PRICELIST (POP-UP GAMBAR BESAR) -->
<!-- ========================================== -->
<div class="modal fade" id="modalPrice1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Pricelist SIXCARWASH</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/pricelist-1.jpg') }}" class="img-fluid rounded-3" alt="Pricelist Full" style="max-height: 75vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPrice2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Pricelist Salon & Detailing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/pricelist-2.jpg') }}" class="img-fluid rounded-3" alt="Pricelist Full" style="max-height: 75vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPrice3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content card-theme">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Daftar Harga & Bundling</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="{{ asset('images/steam/infografis-harga.jpg') }}" class="img-fluid rounded-3" alt="Infografis Full" style="max-height: 75vh; width: 100%; object-fit: contain;">
            </div>
            <div class="modal-footer border-top border-secondary">
                <button type="button" class="btn btn-secondary w-100 py-2" data-bs-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- SCRIPT UNTUK KIRIM WHATSAPP                -->
<!-- ========================================== -->
<script>
    function kirimWhatsApp() {
        // Ambil nilai dari input form
        let nama = document.getElementById('namaMember').value;
        let hp = document.getElementById('hpMember').value;

        // Validasi sederhana
        if (nama === '' || hp === '') {
            alert('Mohon lengkapi Nama dan Nomor Handphone Anda!');
            return;
        }

        // Nomor WhatsApp tujuan (gunakan awalan 62)
        let noWa = '6282374514561';

        // Susun pesan
        let pesan = `Halo Admin SIXCARWASH, saya ingin mendaftar sebagai Member.%0A%0A*Nama:* ${nama}%0A*No. Handphone:* ${hp}%0A%0AMohon segera diproses ya. Terima kasih!`;

        // Buka link WhatsApp di tab baru
        window.open(`https://wa.me/${noWa}?text=${pesan}`, '_blank');
    }
</script>

@endsection