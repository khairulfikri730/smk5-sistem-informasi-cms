@extends('admin.layouts.main')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
</div>

@if(session('status') && session('message'))
<div class="alert alert-{{ session('status') }} alert-dismissible fade show" role="alert">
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
                        <th>Kode & Nama Aset</th>
                        <th>Kondisi Saat Ini</th>
                        <th>Diajukan Oleh</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Alasan</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingDisposals as $index => $item)
                    <tr>
                        <td>{{ $pendingDisposals->firstItem() + $index }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $item->nama_inventaris }}</div>
                            <div class="small text-muted">{{ $item->kode_inventaris ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-danger">Rusak Berat</span>
                        </td>
                        <td>{{ $item->disposalRecommendedBy->name ?? 'Kepala Lab' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->disposal_recommended_at)->format('d M Y H:i') }}</td>
                        <td>{{ $item->disposal_reason }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.kepala-sekolah.approve-disposal', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin menyetujui penghapusan aset ini?')">
                                    <i class="bi bi-check-circle me-1"></i> Setuju
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $item->id }}">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kepala-sekolah.reject-disposal', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Penghapusan Aset</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p>Silakan berikan alasan penolakan penghapusan untuk aset <strong>{{ $item->nama_inventaris }}</strong>.</p>
                                                <div class="mb-3">
                                                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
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
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada pengajuan penghapusan aset yang pending.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $pendingDisposals->links() }}
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-secondary">Riwayat Persetujuan Penghapusan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama Aset</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Tanggal Proses</th>
                        <th>Oleh</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($disposalHistory as $item)
                    <tr>
                        <td>{{ $item->nama_inventaris }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td>
                            @if($item->disposal_status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->disposal_approved_at)->format('d M Y') }}</td>
                        <td>{{ $item->disposalApprovedBy->name ?? '-' }}</td>
                        <td>{{ $item->disposal_approval_notes }}</td>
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
