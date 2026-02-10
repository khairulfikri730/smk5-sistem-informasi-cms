@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
</div>

@if(session('status') && session('message'))
<div class="alert alert-{{ session('status') == 'success' ? 'success' : (session('status') == 'danger' ? 'danger' : 'warning') }} alert-dismissible fade show" role="alert">
    <strong>{{ session('title') }}</strong> {{ session('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">{{ $header }} (Menunggu Persetujuan)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang & Spesifikasi</th>
                        <th>Laboratorium</th>
                        <th>Jumlah</th>
                        <th>Estimasi Harga</th>
                        <th>Diajukan Oleh</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Alasan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingProcurements as $index => $item)
                    <tr>
                        <td>{{ $pendingProcurements->firstItem() + $index }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $item->nama_barang }}</div>
                            <div class="small text-muted">{{ Str::limit($item->spesifikasi, 50) }}</div>
                        </td>
                        <td>{{ $item->labor->nama_labor ?? '-' }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>
                            <div>Satuan: Rp {{ number_format($item->estimasi_harga_satuan, 0, ',', '.') }}</div>
                            <div class="font-weight-bold text-primary">Total: Rp {{ number_format($item->estimasi_total_harga, 0, ',', '.') }}</div>
                        </td>
                        <td>{{ $item->user->name ?? 'Kepala Lab' }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>{{ $item->alasan_pengadaan }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-success mb-1" data-bs-toggle="modal" data-bs-target="#approveModal{{ $item->id }}">
                                <i class="bi bi-check-circle me-1"></i> Setuju
                            </button>
                            <button type="button" class="btn btn-sm btn-danger mb-1" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $item->id }}">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                            
                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kepala-sekolah.approve-procurement', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Setujui Pengadaan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Apakah Anda yakin menyetujui pengadaan <strong>{{ $item->nama_barang }}</strong> sejumlah {{ $item->jumlah }} unit?</p>
                                                <p class="text-muted small">Total Estimasi: Rp {{ number_format($item->estimasi_total_harga, 0, ',', '.') }}</p>
                                                <div class="mb-3">
                                                    <label for="catatan" class="form-label">Catatan Persetujuan (Opsional)</label>
                                                    <textarea class="form-control" name="catatan" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Setujui Pengadaan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kepala-sekolah.reject-procurement', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Pengadaan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Silakan berikan alasan penolakan untuk pengadaan <strong>{{ $item->nama_barang }}</strong>.</p>
                                                <div class="mb-3">
                                                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" name="alasan_penolakan" rows="3" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada pengajuan pengadaan yang pending.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $pendingProcurements->links() }}
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-secondary">Riwayat Persetujuan Pengadaan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Laboratorium</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal Proses</th>
                        <th>Oleh</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($procurementHistory as $item)
                    <tr>
                        <td>
                            <div class="font-weight-bold">{{ $item->nama_barang }}</div>
                            <small>{{ $item->jumlah }} unit</small>
                        </td>
                        <td>{{ $item->labor->nama_labor ?? '-' }}</td>
                        <td>Rp {{ number_format($item->estimasi_total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                        </td>
                        <td>{{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->format('d M Y') : '-' }}</td>
                        <td>{{ $item->approver->name ?? '-' }}</td>
                        <td>{{ $item->approval_notes }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-3 text-muted">Belum ada riwayat persetujuan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
