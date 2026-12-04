@extends('layouts.admin')

@section('title', 'Laporan Steam')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <!-- Header & Tombol Export -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="color: #081426;">Laporan Steam Cuci</h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Rekapitulasi seluruh transaksi cucian kendaraan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.steam.excel') }}" class="btn btn-success fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.steam.pdf') }}" target="_blank" class="btn btn-danger fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                    <h6 class="text-primary fw-bold mb-1">Total Pendapatan</h6>
                    <h3 class="fw-bold mb-0 text-dark">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                    <h6 class="text-success fw-bold mb-1">Total Unit Tercuci</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalUnit }} Kendaraan</h3>
                </div>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Plat Nomor</th>
                        <th>Penyuci 1</th>
                        <th>Penyuci 2</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $index => $unit)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($unit->tanggal)->format('d M Y') }}</td>
                        <td>
                            @if($unit->jenis_kendaraan == 'Mobil')
                                <span class="badge bg-primary">Mobil</span>
                            @else
                                <span class="badge bg-success">Motor</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $unit->plat_nomor ?? '-' }}</td>
                        <td>{{ $unit->nama_penyuci_1 }}</td>
                        <td>{{ $unit->nama_penyuci_2 ?? '-' }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($unit->harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data cucian.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6" class="text-end">Total Pendapatan:</th>
                        <th class="text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection