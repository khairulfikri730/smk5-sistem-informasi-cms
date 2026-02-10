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
        <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman Pihak Luar (Menunggu Persetujuan)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Peminjam</th>
                        <th>Instansi</th>
                        <th>Tujuan</th>
                        <th>Tanggal Pinjam</th>
                        <th>Durasi</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingBorrowings as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ $item->instansi }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($item->tanggal_kembali)) }} Hari</td>
                        <td class="text-center">
                            <form action="{{ route('admin.kepala-sekolah.approve-external-borrowing', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui peminjaman ini?')">
                                    <i class="bi bi-check-circle"></i> Setuju
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectExternalModal{{ $item->id }}">
                                <i class="bi bi-x-circle"></i> Tolak
                            </button>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectExternalModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kepala-sekolah.reject-external-borrowing', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Peminjaman</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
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
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada permohonan peminjaman eksternal yang pending.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            @if(method_exists($pendingBorrowings, 'links'))
                {{ $pendingBorrowings->links() }}
            @endif
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-secondary">Riwayat Peminjaman Eksternal</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Instansi</th>
                        <th>Status</th>
                        <th>Tanggal Proses</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowingHistory as $item)
                    <tr>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ $item->instansi }}</td>
                        <td>
                            @if($item->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($item->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($item->status) }}</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->updated_at)->format('d M Y') }}</td>
                        <td>{{ $item->alasan_penolakan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
