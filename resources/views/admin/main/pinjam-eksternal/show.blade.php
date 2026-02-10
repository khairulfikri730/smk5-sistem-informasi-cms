@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Detail peminjaman oleh {{ $pinjam->nama_peminjam }}</p>
        </div>
        <a href="{{ route('admin.pinjam-eksternal.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Main Info -->
        <div class="col-lg-8">
            <!-- Status Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Status Peminjaman</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge {{ $pinjam->status_badge_class }} fs-6 me-3">
                            {{ $pinjam->status_label }}
                        </span>
                        @if($pinjam->status == 'ditolak')
                            <span class="text-danger">{{ $pinjam->alasan_penolakan }}</span>
                        @endif
                    </div>

                    <!-- Approval Timeline -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card @if($pinjam->approved_by_kepala_lab) border-success @else border-secondary @endif">
                                <div class="card-body">
                                    <h6><i class="bi bi-person-check me-2"></i>Persetujuan Kepala Lab</h6>
                                    @if($pinjam->approved_by_kepala_lab)
                                        <span class="text-success"><i class="bi bi-check-circle"></i> Disetujui</span><br>
                                        <small class="text-muted">oleh {{ $pinjam->approverKepalaLab->nama ?? 'N/A' }}</small><br>
                                        <small class="text-muted">{{ $pinjam->approved_at_kepala_lab ? \Carbon\Carbon::parse($pinjam->approved_at_kepala_lab)->format('d/m/Y H:i') : '-' }}</small>
                                    @else
                                        <span class="text-warning">Menunggu</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card @if($pinjam->approved_by_kepala_sekolah) border-success @else border-secondary @endif">
                                <div class="card-body">
                                    <h6><i class="bi bi-person-check me-2"></i>Persetujuan Kepala Sekolah</h6>
                                    @if($pinjam->approved_by_kepala_sekolah)
                                        <span class="text-success"><i class="bi bi-check-circle"></i> Disetujui</span><br>
                                        <small class="text-muted">oleh {{ $pinjam->approverKepalaSekolah->nama ?? 'N/A' }}</small><br>
                                        <small class="text-muted">{{ $pinjam->approved_at_kepala_sekolah ? \Carbon\Carbon::parse($pinjam->approved_at_kepala_sekolah)->format('d/m/Y H:i') : '-' }}</small>
                                    @else
                                        <span class="text-warning">Menunggu</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Borrower Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Identitas Peminjam</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama</th>
                                    <td>{{ $pinjam->nama_peminjam }}</td>
                                </tr>
                                <tr>
                                    <th>Instansi</th>
                                    <td>{{ $pinjam->instansi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>No HP</th>
                                    <td>{{ $pinjam->no_hp }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $pinjam->email ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">No Identitas</th>
                                    <td>{{ $pinjam->no_identitas }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $pinjam->alamat ?? '-' }}</td>
                                </tr>
                            </table>
                            @if($pinjam->foto_identitas)
                                <a href="{{ asset('storage/' . $pinjam->foto_identitas) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-image me-2"></i>Lihat Foto ID
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Borrowing Details -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Detail Peminjaman</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Alat</th>
                            <td>{{ $pinjam->inventaris->nama_inventaris ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>{{ $pinjam->jumlah }}</td>
                        </tr>
                        <tr>
                            <th>Laboratorium</th>
                            <td>{{ $pinjam->laboratorium->nama_labor ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Kembali</th>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tujuan</th>
                            <td>{{ $pinjam->tujuan }}</td>
                        </tr>
                        @if($pinjam->tanggal_kembali_aktual)
                        <tr>
                            <th>Dikembalikan</th>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali_aktual)->format('d F Y') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Return Info (if returned) -->
            @if($pinjam->status == 'dikembalikan')
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Pengembalian</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Kondisi Kembali</th>
                            <td>
                                <span class="badge @if($pinjam->kondisi_kembali == 'baik') bg-success @else bg-danger @endif">
                                    {{ $pinjam->kondisi_kembali_label }}
                                </span>
                            </td>
                        </tr>
                        @if($pinjam->catatan_kerusakan)
                        <tr>
                            <th>Catatan Kerusakan</th>
                            <td>{{ $pinjam->catatan_kerusakan }}</td>
                        </tr>
                        @endif
                        @if($pinjam->nilai_ganti_rugi)
                        <tr>
                            <th>Nilai Ganti Rugi</th>
                            <td>Rp {{ number_format($pinjam->nilai_ganti_rugi, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Status Pembayaran</th>
                            <td>
                                @if($pinjam->ganti_rugi_lunas)
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
            @endif
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    @if($pinjam->canBeApprovedByKepalaLab() && (auth()->user()->isKepalaLab() || auth()->user()->isSuperAdmin()))
                        <form action="{{ route('admin.pinjam-eksternal.approve-kepala-lab', $pinjam->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-lg me-2"></i>Setujui (Kepala Lab)
                            </button>
                        </form>
                    @endif

                    @if($pinjam->canBeApprovedByKepalaSekolah() && (auth()->user()->isKepalaSekolah() || auth()->user()->isSuperAdmin()))
                        <form action="{{ route('admin.pinjam-eksternal.approve-kepala-sekolah', $pinjam->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-lg me-2"></i>Setujui (Kepala Sekolah)
                            </button>
                        </form>
                    @endif

                    @if($pinjam->canBeRejected())
                        <button type="button" class="btn btn-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-lg me-2"></i>Tolak Peminjaman
                        </button>
                    @endif

                    @if($pinjam->canBeBorrowed())
                        <form action="{{ route('admin.pinjam-eksternal.mark-borrowed', $pinjam->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-up-right me-2"></i>Tandai Sudah Diserahkan
                            </button>
                        </form>
                    @endif

                    @if($pinjam->canBeReturned())
                        <button type="button" class="btn btn-info w-100 mb-2" data-bs-toggle="modal" data-bs-target="#returnModal">
                            <i class="bi bi-box-arrow-in-down me-2"></i>Catat Pengembalian
                        </button>
                    @endif

                    @if($pinjam->status == 'menunggu_kepala_lab')
                        <a href="{{ route('admin.pinjam-eksternal.edit', $pinjam->id) }}" class="btn btn-warning w-100 mb-2">
                            <i class="bi bi-pencil me-2"></i>Edit Data
                        </a>
                    @endif

                    <hr>
                    <small class="text-muted">
                        Dicatat oleh: {{ $pinjam->creator->nama ?? 'N/A' }}<br>
                        Pada: {{ $pinjam->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.pinjam-eksternal.reject', $pinjam->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alasan_penolakan" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.pinjam-eksternal.mark-returned', $pinjam->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Catat Pengembalian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kondisi Alat Saat Dikembalikan <span class="text-danger">*</span></label>
                        <select class="form-select" name="kondisi_kembali" required>
                            @foreach($kondisiOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Kerusakan (jika ada)</label>
                        <textarea class="form-control" name="catatan_kerusakan" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Ganti Rugi (jika ada)</label>
                        <input type="number" class="form-control" name="nilai_ganti_rugi" min="0" step="1000">
                        <small class="text-muted">Isi jika alat rusak/hilang dan peminjam harus mengganti</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
