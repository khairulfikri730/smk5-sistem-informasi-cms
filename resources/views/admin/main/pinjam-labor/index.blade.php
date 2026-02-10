@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Kelola peminjaman ruangan laboratorium</p>
        </div>
        <a href="{{ route('admin.pinjam-labor.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Input Peminjaman
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small">Menunggu Persetujuan</div>
                            <div class="text-lg fw-bold">{{ $stats['menunggu'] }}</div>
                        </div>
                        <i class="bi bi-hourglass-split text-white-50 display-6"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small">Disetujui</div>
                            <div class="text-lg fw-bold">{{ $stats['disetujui'] }}</div>
                        </div>
                        <i class="bi bi-check-circle text-white-50 display-6"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small">Selesai</div>
                            <div class="text-lg fw-bold">{{ $stats['selesai'] }}</div>
                        </div>
                        <i class="bi bi-check-all text-white-50 display-6"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small">Ditolak</div>
                            <div class="text-lg fw-bold">{{ $stats['ditolak'] }}</div>
                        </div>
                        <i class="bi bi-x-circle text-white-50 display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pinjam-labor.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary me-2">Filte</button>
                    <a href="{{ route('admin.pinjam-labor.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pinjaman as $p)
                        <tr>
                            <td>#{{ $p->id }}</td>
                            <td>
                                @if($p->user_id)
                                    <strong>{{ $p->user->nama }}</strong> <br>
                                    <small class="text-muted">{{ ucfirst($p->user->role) }}</small>
                                @else
                                    <strong>{{ $p->nama }}</strong> <br>
                                    @if($p->email) <small class="text-muted d-block">{{ $p->email }}</small> @endif
                                    @if($p->no_hp) <small class="text-muted d-block">{{ $p->no_hp }}</small> @endif
                                    <small class="text-muted">Eksternal</small>
                                @endif
                            </td>
                            <td>{{ $p->labor->nama_labor ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $p->waktu }}</td>
                            <td>
                                @if($p->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($p->status == 'Disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($p->status == 'Ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @elseif($p->status == 'Selesai')
                                    <span class="badge bg-info text-dark">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailModal{{ $p->id }}" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    
                                    @if($p->status == 'Menunggu')
                                    <form action="{{ route('admin.pinjam-labor.update-status', $p->id) }}" method="POST" onsubmit="return confirm('Setujui peminjaman ini?')">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Disetujui">
                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $p->id }}" title="Tolak">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                    @endif

                                    @if($p->status == 'Disetujui')
                                    <form action="{{ route('admin.pinjam-labor.update-status', $p->id) }}" method="POST" onsubmit="return confirm('Tandai selesai?')">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Selesai">
                                        <button type="submit" class="btn btn-sm btn-primary" title="Selesai">
                                            <i class="bi bi-flag"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <form action="{{ route('admin.pinjam-labor.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Detail Modal -->
                                <div class="modal fade" id="detailModal{{ $p->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Peminjaman #{{ $p->id }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table table-borderless">
                                                    <tr><th>Peminjam</th><td>: <strong>{{ $p->user ? $p->user->nama : $p->nama }}</strong></td></tr>
                                                    @if($p->email) <tr><th>Email</th><td>: {{ $p->email }}</td></tr> @endif
                                                    @if($p->no_hp) <tr><th>No. HP</th><td>: {{ $p->no_hp }}</td></tr> @endif
                                                    <tr><th>Ruangan</th><td>: {{ $p->labor->nama_labor ?? '-' }}</td></tr>
                                                    <tr><th>Tanggal</th><td>: {{ $p->tanggal }}</td></tr>
                                                    <tr><th>Waktu</th><td>: {{ $p->waktu }}</td></tr>
                                                    <tr><th>Keperluan</th><td>: {{ $p->keperluan }}</td></tr>
                                                    <tr><th>Status</th><td>: {{ $p->status }}</td></tr>
                                                    <tr><th>Catatan Admin</th><td>: {{ $p->catatan_admin ?? '-' }}</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $p->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.pinjam-labor.update-status', $p->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="Ditolak">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tolak Peminjaman</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Alasan Penolakan</label>
                                                        <textarea name="catatan_admin" class="form-control" REQUIRED></textarea>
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
                            <td colspan="7" class="text-center py-4">Belum ada data peminjaman ruangan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($pinjaman->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $pinjaman->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
