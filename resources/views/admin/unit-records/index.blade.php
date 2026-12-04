@extends('layouts.admin')

@section('title', 'Catatan Unit Cucian')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="color: #081426;">Catatan Unit Cucian</h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola data kendaraan yang dicuci dan petugasnya.</p>
            </div>
            <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="border-radius: 10px;">
                <i class="bi bi-plus-lg me-2"></i> Tambah Catatan
            </button>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('admin.unit-records.index') }}" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="search" class="form-control" placeholder="Cari plat nomor atau penyuci..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.unit-records.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                        <th>Keterangan</th> <!-- KOLOM BARU -->
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($units as $index => $unit)
                    <tr>
                        <td class="text-center">{{ $units->firstItem() + $index }}</td>
                        <td>{{ \Carbon\Carbon::parse($unit->tanggal)->format('d M Y') }}</td>
                        <td>
                            @if($unit->jenis_kendaraan == 'Mobil')
                                <span class="badge bg-primary"><i class="bi bi-car-front-fill me-1"></i> Mobil</span>
                            @else
                                <span class="badge bg-success"><i class="bi bi-bicycle me-1"></i> Motor</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $unit->plat_nomor ?? '-' }}</td>
                        <td>{{ $unit->nama_penyuci_1 }}</td>
                        <td>{{ $unit->nama_penyuci_2 ?? '-' }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($unit->harga, 0, ',', '.') }}</td>
                        <td>{{ $unit->keterangan ?? '-' }}</td> <!-- DATA KETERANGAN -->
                        <td>
                            <!-- Tombol Cetak Struk -->
                            <a href="{{ route('admin.unit-records.print', $unit->id) }}" target="_blank" class="btn btn-sm btn-info text-white fw-bold" title="Cetak Struk">
                                <i class="bi bi-printer"></i>
                            </a>
                            <button class="btn btn-sm btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $unit->id }}" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('admin.unit-records.destroy', $unit->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-bold" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $unit->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">Edit Catatan Unit</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.unit-records.update', $unit->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Tanggal</label>
                                                <input type="date" name="tanggal" class="form-control" value="{{ $unit->tanggal }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Jenis Kendaraan</label>
                                                <select name="jenis_kendaraan" class="form-select jenis-kendaraan-edit" required>
                                                    <option value="Mobil" {{ $unit->jenis_kendaraan == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                                    <option value="Motor" {{ $unit->jenis_kendaraan == 'Motor' ? 'selected' : '' }}>Motor</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Plat Nomor (Opsional)</label>
                                            <input type="text" name="plat_nomor" class="form-control" value="{{ $unit->plat_nomor }}">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Penyuci 1</label>
                                                <input type="text" name="nama_penyuci_1" class="form-control" value="{{ $unit->nama_penyuci_1 }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Penyuci 2 (Khusus Mobil)</label>
                                                <input type="text" name="nama_penyuci_2" class="form-control penyuci-2-edit" value="{{ $unit->nama_penyuci_2 }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Harga (Rp)</label>
                                            <input type="number" name="harga" class="form-control" value="{{ $unit->harga }}" required min="0">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                                            <textarea name="keterangan" class="form-control" rows="2">{{ $unit->keterangan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $units->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Tambah Catatan Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.unit-records.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" id="jenisKendaraanTambah" class="form-select" required>
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Plat Nomor (Opsional)</label>
                        <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 1234 XYZ">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penyuci 1</label>
                            <input type="text" name="nama_penyuci_1" class="form-control" placeholder="Nama Penyuci 1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Penyuci 2 (Khusus Mobil)</label>
                            <input type="text" name="nama_penyuci_2" id="penyuci2Tambah" class="form-control" placeholder="Nama Penyuci 2">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 40000" required min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Cuci + Wax"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('jenisKendaraanTambah').addEventListener('change', function() {
        let penyuci2 = document.getElementById('penyuci2Tambah');
        if (this.value === 'Motor') {
            penyuci2.value = '';
            penyuci2.disabled = true;
            penyuci2.placeholder = 'Tidak perlu diisi untuk Motor';
        } else {
            penyuci2.disabled = false;
            penyuci2.placeholder = 'Nama Penyuci 2';
        }
    });

    document.querySelectorAll('.jenis-kendaraan-edit').forEach(function(select) {
        select.addEventListener('change', function() {
            let modal = this.closest('.modal-content');
            let penyuci2 = modal.querySelector('.penyuci-2-edit');
            
            if (this.value === 'Motor') {
                penyuci2.value = '';
                penyuci2.disabled = true;
                penyuci2.placeholder = 'Tidak perlu diisi untuk Motor';
            } else {
                penyuci2.disabled = false;
                penyuci2.placeholder = 'Nama Penyuci 2';
            }
        });
    });
</script>
@endpush