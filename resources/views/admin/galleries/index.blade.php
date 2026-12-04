@extends('layouts.admin')

@section('title', 'Galeri Foto')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="color: #081426;">Kelola Galeri</h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Unggah foto-foto hasil pengerjaan atau suasana SIXCARWASH.</p>
            </div>
            <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="border-radius: 10px;">
                <i class="bi bi-upload me-2"></i> Upload Gambar
            </button>
        </div>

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
                        <th>Gambar</th>
                        <th>Judul Foto</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $index => $gallery)
                    <tr>
                        <td class="text-center">{{ $galleries->firstItem() + $index }}</td>
                        <td>
                            <!-- Menampilkan gambar dari storage -->
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="Foto" class="img-thumbnail" style="width: 120px; height: 80px; object-fit: cover;">
                        </td>
                        <td class="fw-semibold">{{ $gallery->title }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $gallery->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-bold">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $gallery->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">Edit Galeri</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Judul Foto</label>
                                            <input type="text" name="title" class="form-control" value="{{ $gallery->title }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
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
                        <td colspan="4" class="text-center text-muted py-4">Belum ada gambar galeri.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Upload Gambar Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- PERHATIKAN: enctype="multipart/form-data" WAJIB ADA UNTUK UPLOAD FILE -->
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Foto</label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Cuci Mobil Premium" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih File Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Upload Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection