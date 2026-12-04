@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<style>
    /* Styling Khusus Kartu Statistik Dashboard */
    .stat-card {
        border-radius: 20px;
        padding: 25px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    /* Warna Gradasi untuk tiap Card */
    .card-blue { background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%); }
    .card-green { background: linear-gradient(135deg, #198754 0%, #20c997 100%); }
    .card-orange { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
    .card-dark { background: linear-gradient(135deg, #212529 0%, #495057 100%); }

    /* Styling Ikon di dalam Card */
    .stat-icon {
        position: absolute;
        right: -10px;
        bottom: -15px;
        font-size: 6rem;
        opacity: 0.2;
        transform: rotate(-15deg);
        transition: 0.3s;
    }
    .stat-card:hover .stat-icon {
        transform: rotate(0deg) scale(1.1);
    }

    .stat-title {
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        opacity: 0.9;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1;
    }
    
    /* Welcome Card */
    .welcome-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        border-left: 5px solid #0d6efd;
    }
</style>

<!-- Bagian Atas: Kartu Statistik -->
<div class="row g-4">
    <!-- Card 1: Cafe -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card card-blue">
            <div class="stat-title">Total Penjualan Cafe</div>
            <h2 class="stat-number">Rp {{ number_format($totalCafeRevenue, 0, ',', '.') }}</h2>
            <div style="font-size: 0.8rem; margin-top: 5px;">{{ $totalCafeSales }} Transaksi</div>
            <i class="bi bi-cup-hot-fill stat-icon"></i>
        </div>
    </div>

    <!-- Card 2: Steam -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card card-green">
            <div class="stat-title">Total Steam Cuci</div>
            <h2 class="stat-number">Rp {{ number_format($totalSteamRevenue, 0, ',', '.') }}</h2>
            <div style="font-size: 0.8rem; margin-top: 5px;">{{ $totalSteamUnits }} Kendaraan</div>
            <i class="bi bi-car-front-fill stat-icon"></i>
        </div>
    </div>

    <!-- Card 3: User -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card card-orange">
            <div class="stat-title">Total Akun Admin</div>
            <h2 class="stat-number">{{ $totalUsers }}</h2>
            <div style="font-size: 0.8rem; margin-top: 5px;">Pengguna Terdaftar</div>
            <i class="bi bi-people-fill stat-icon"></i>
        </div>
    </div>

    <!-- Card 4: Status -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card card-dark">
            <div class="stat-title">Status Sistem</div>
            <h2 class="stat-number">ONLINE</h2>
            <div style="font-size: 0.8rem; margin-top: 5px;">Berjalan Normal</div>
            <i class="bi bi-server stat-icon"></i>
        </div>
    </div>
</div>

<!-- Bagian Tengah: Grafik -->
<div class="row mt-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0" style="color: #081426;"><i class="bi bi-bar-chart-fill text-primary me-2"></i> Perbandingan Pendapatan</h5>
                <p class="text-muted small mt-1">Total pendapatan dari Cafe vs Steam</p>
            </div>
            <div class="card-body p-4">
                <!-- Canvas untuk Chart.js -->
                <canvas id="revenueChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Welcome Card -->
    <div class="col-12 col-lg-4 mt-4 mt-lg-0">
        <div class="welcome-card h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                    <i class="bi bi-emoji-smile fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1" style="color: #081426;">Selamat Datang!</h5>
                    <p class="text-muted small mb-0">Panel Admin SIXCARWASH</p>
                </div>
            </div>
            <hr class="my-3 text-muted">
            <p class="text-muted small mb-0" style="line-height: 1.8;">
                Gunakan menu di sebelah kiri untuk mengelola data. Pastikan data penjualan dan unit cucian selalu diperbarui agar grafik di samping akurat.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Mengambil data dari Controller
        const chartData = @json($chartData);

        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'bar', // Jenis grafik: bar (batang)
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Total Pendapatan (Rp)',
                    data: chartData.data,
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.8)', // Biru untuk Cafe
                        'rgba(25, 135, 84, 0.8)'   // Hijau untuk Steam
                    ],
                    borderColor: [
                        'rgba(13, 110, 253, 1)',
                        'rgba(25, 135, 84, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 10, // Ujung batang melengkung
                    barThickness: 80  // Ketebalan batang
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false // Menyembunyikan legenda bawaan karena sudah ada label di bawah
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    // Format angka ke Rupiah
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + ' Jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000) + ' Rb';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush