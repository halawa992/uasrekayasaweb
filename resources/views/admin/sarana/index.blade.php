@extends('layouts.admin')

@section('title', 'Data Sarana Prasarana')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <!-- Header & Tombol Aksi -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color: #1e293b;">Inventaris Sarana & Prasarana</h5>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Kelola data fasilitas dan peralatan laboratorium.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.sarana.pdf') }}" target="_blank" class="btn btn-danger fw-bold shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
                </a>
                <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="border-radius: 10px;">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Data
                </button>
            </div>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Custom Search Bar -->
        <div class="row mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="customSearch" class="form-control border-start-0 bg-light" placeholder="Cari nama sarana, jenis, atau lokasi...">
                </div>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="tableSarana">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Sarana</th>
                        <th>Gambar</th>
                        <th>Nama Sarana</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th>Catatan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sarana as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-secondary">SRN-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                        <td>
                            @if($item->gambar)
                                <img src="{{ asset($item->gambar) }}" alt="Foto" class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->nama_sarana }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>
                            @if($item->kondisi == 'Baik')
                                <span class="badge bg-success">Baik</span>
                            @elseif($item->kondisi == 'Rusak Ringan')
                                <span class="badge bg-warning text-dark">Rusak Ringan</span>
                            @else
                                <span class="badge bg-danger">Rusak Berat</span>
                            @endif
                        </td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('admin.sarana.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-bold">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">Edit Data Sarana</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.sarana.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama Sarana</label>
                                            <input type="text" name="nama_sarana" class="form-control" value="{{ $item->nama_sarana }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Jenis</label>
                                                <input type="text" name="jenis" class="form-control" value="{{ $item->jenis }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Kondisi</label>
                                                <select name="kondisi" class="form-select" required>
                                                    <option value="Baik" {{ $item->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                                                    <option value="Rusak Ringan" {{ $item->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                                    <option value="Rusak Berat" {{ $item->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Lokasi</label>
                                            <input type="text" name="lokasi" class="form-control" value="{{ $item->lokasi }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Catatan Tambahan</label>
                                            <textarea name="catatan" class="form-control" rows="2">{{ $item->catatan }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                                            <input type="file" name="gambar" class="form-control" accept="image/*">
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
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Tambah Data Sarana</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sarana.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Sarana</label>
                        <input type="text" name="nama_sarana" class="form-control" placeholder="Contoh: PC Desktop" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis</label>
                            <input type="text" name="jenis" class="form-control" placeholder="Contoh: Elektronik" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kondisi</label>
                            <select name="kondisi" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputer 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Layar bergaris, perlu service."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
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
    $(document).ready(function() {
        // Inisialisasi DataTables
        var table = $('#tableSarana').DataTable({
            "dom": 'lrtip', // Menyembunyikan search bawaan dan info
            language: {
                lengthMenu: "Tampilkan _MENU_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Kembali"
                }
            }
        });

        // Menghubungkan Custom Search Bar dengan DataTables
        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });
    });
</script>
@endpush