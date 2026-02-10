@extends('siswa.layouts.main')

@section('css')
<style>
    .pinjam-card {
        border-radius: var(--radius);
        background-color: #fff;
        box-shadow: var(--shadow);
        margin-bottom: 1rem;
        transition: transform 0.2s ease;
    }
    
    .pinjam-card:hover {
        transform: translateY(-3px);
    }
    
    .pinjam-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .pinjam-body {
        padding: 1.5rem;
    }
    
    .pinjam-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-weight: 500;
        color: var(--text-dark);
    }
    
    .badge-warning { background-color: #ffc107; color: #212529; }
    .badge-success { background-color: #198754; color: #fff; }
    .badge-danger { background-color: #dc3545; color: #fff; }
    .badge-info { background-color: #0dcaf0; color: #212529; }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
    }
    
    .empty-state i {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }
    
    .stats-card {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        color: #fff;
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
    }
    
    .stat-label {
        font-size: 0.85rem;
        opacity: 0.9;
    }
    
    @media (max-width: 768px) {
        .pinjam-info {
            grid-template-columns: 1fr;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted">Lihat dan kelola peminjaman alat laboratorium Anda</p>
        </div>
        <a href="{{ route('siswa.pinjam-alat.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajukan Peminjaman
        </a>
    </div>
    
    <!-- Stats -->
    <div class="stats-card">
        <div class="stats-grid">
            <div>
                <div class="stat-number">{{ $pinjaman->where('status', 'Menunggu')->count() }}</div>
                <div class="stat-label">Menunggu</div>
            </div>
            <div>
                <div class="stat-number">{{ $pinjaman->where('status', 'Disetujui')->whereNull('returned_at')->count() }}</div>
                <div class="stat-label">Aktif</div>
            </div>
            <div>
                <div class="stat-number">{{ $pinjaman->where('status', 'Dikembalikan')->count() }}</div>
                <div class="stat-label">Dikembalikan</div>
            </div>
            <div>
                <div class="stat-number">{{ $pinjaman->total() }}</div>
                <div class="stat-label">Total</div>
            </div>
        </div>
    </div>
    
    <!-- Borrowing List -->
    @forelse($pinjaman as $pinjam)
    <div class="pinjam-card">
        <div class="pinjam-header">
            <div>
                <h5 class="mb-0">{{ $pinjam->item_name }}</h5>
                <small class="text-muted">ID: #{{ $pinjam->id }}</small>
            </div>
            <span class="badge {{ $pinjam->status_badge_class }}">{{ $pinjam->status }}</span>
        </div>
        <div class="pinjam-body">
            <div class="pinjam-info">
                <div class="info-item">
                    <span class="info-label">Jumlah</span>
                    <span class="info-value">{{ $pinjam->jumlah ?? 1 }} Unit</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Pinjam</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Kembali</span>
                    <span class="info-value">{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') : '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Lokasi Penggunaan</span>
                    <span class="info-value">{{ $pinjam->lokasi_label }}</span>
                </div>
            </div>
            
            <div class="mt-3">
                <strong>Tujuan:</strong>
                <p class="mb-0 text-muted">{{ $pinjam->tujuan }}</p>
            </div>
            
            @if($pinjam->isInputByAdmin())
            <div class="mt-2">
                <small class="text-muted">
                    <i class="bi bi-person-badge me-1"></i>
                    Diinputkan oleh: {{ $pinjam->createdBy->nama ?? 'Admin' }}
                </small>
            </div>
            @endif
            
            @if($pinjam->catatan_admin)
            <div class="mt-2 alert alert-light">
                <small><strong>Catatan Admin:</strong> {{ $pinjam->catatan_admin }}</small>
            </div>
            @endif
            
            <div class="mt-3">
                <a href="{{ route('siswa.pinjam-alat.show', $pinjam->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Detail
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="bi bi-box-seam d-block"></i>
        <h5>Belum Ada Peminjaman</h5>
        <p class="text-muted">Anda belum pernah mengajukan peminjaman alat</p>
        <a href="{{ route('siswa.pinjam-alat.create') }}" class="btn btn-primary mt-3">
            <i class="bi bi-plus-circle me-2"></i>Ajukan Peminjaman Pertama
        </a>
    </div>
    @endforelse
    
    <!-- Pagination -->
    @if($pinjaman->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $pinjaman->links() }}
    </div>
    @endif
</div>
@endsection
