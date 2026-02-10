@extends('admin.layouts.main')

@section('css')
<style>
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .stat-icon.warning { background: #fff3cd; color: #856404; }
    .stat-icon.success { background: #d1e7dd; color: #0f5132; }
    .stat-icon.info { background: #cff4fc; color: #055160; }
    
    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .filter-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .badge-warning { background-color: #ffc107 !important; color: #212529 !important; }
    .badge-success { background-color: #198754 !important; color: #fff !important; }
    .badge-danger { background-color: #dc3545 !important; color: #fff !important; }
    .badge-info { background-color: #0dcaf0 !important; color: #212529 !important; }
    
    .action-btns .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    
    .input-by-admin {
        font-size: 0.75rem;
        color: #6c757d;
        display: block;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Kelola semua peminjaman alat laboratorium</p>
        </div>
        <a href="{{ route('admin.pinjam-alat.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Input Peminjaman
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-number">{{ $stats['menunggu'] }}</div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div class="stat-number">{{ $stats['disetujui'] }}</div>
                <div class="stat-label">Aktif Dipinjam</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-arrow-return-left"></i>
            </div>
            <div>
                <div class="stat-number">{{ $stats['dikembalikan'] }}</div>
                <div class="stat-label">Sudah Dikembalikan</div>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form action="{{ route('admin.pinjam-alat.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama peminjam / alat" value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-secondary me-2">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('admin.pinjam-alat.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
    
    <!-- Data Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="pinjamTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjaman as $pinjam)
                        <tr>
                            <td>#{{ $pinjam->id }}</td>
                            <td>
                                {{ $pinjam->borrower_name }}
                                @if($pinjam->isInputByAdmin())
                                    <span class="input-by-admin">
                                        <i class="bi bi-person-badge"></i> Input oleh: {{ $pinjam->createdBy->nama ?? 'Admin' }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $pinjam->item_name }}</td>
                            <td>{{ $pinjam->jumlah ?? 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d/m/Y') }}</td>
                            <td>{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge {{ $pinjam->status_badge_class }}">{{ $pinjam->status }}</span>
                            </td>
                            <td class="action-btns">
                                <a href="{{ route('admin.pinjam-alat.show', $pinjam->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                @if($pinjam->canBeApproved())
                                <form action="{{ route('admin.pinjam-alat.approve', $pinjam->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Setujui" onclick="return confirm('Setujui peminjaman ini?')">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" title="Tolak" onclick="rejectPinjaman({{ $pinjam->id }})">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                @endif
                                
                                @if($pinjam->canBeReturned())
                                <form action="{{ route('admin.pinjam-alat.return', $pinjam->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-info" title="Tandai Dikembalikan" onclick="return confirm('Tandai alat sudah dikembalikan?')">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('admin.pinjam-alat.destroy', $pinjam->id) }}" method="POST" class="d-inline" id="deleteForm{{ $pinjam->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="confirmDelete({{ $pinjam->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2 mb-0">Belum ada data peminjaman</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($pinjaman->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $pinjaman->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Penolakan (Opsional)</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="3" placeholder="Berikan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function rejectPinjaman(id) {
        const form = document.getElementById('rejectForm');
        form.action = '{{ url("admin/pinjam-alat") }}/' + id + '/reject';
        new bootstrap.Modal(document.getElementById('rejectModal')).show();
    }
</script>
@endsection
