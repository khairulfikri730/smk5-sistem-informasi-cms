@extends('admin.layouts.main')

@section('css')
<style>
    .detail-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .detail-header {
        background: linear-gradient(135deg, #4ecdc4 0%, #2b6cb0 100%);
        color: #fff;
        padding: 2rem;
    }
    
    .detail-body {
        padding: 2rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    .info-box {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-value {
        font-weight: 500;
        font-size: 1rem;
    }
    
    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #2b6cb0;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .log-item {
        padding: 0.75rem;
        border-left: 3px solid #4ecdc4;
        background: #f8f9fa;
        margin-bottom: 0.5rem;
        border-radius: 0 8px 8px 0;
    }
    
    .log-action {
        font-weight: 500;
    }
    
    .log-time {
        font-size: 0.75rem;
        color: #6c757d;
    }
    
    .log-user {
        font-size: 0.85rem;
        color: #495057;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $header }}</h1>
            <p class="text-muted mb-0">Peminjaman #{{ $pinjam->id }}</p>
        </div>
        <a href="{{ route('admin.pinjam-alat.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="detail-card mb-4">
                <div class="detail-header">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h4 class="mb-1">{{ $pinjam->item_name }}</h4>
                            <p class="mb-0 opacity-75">
                                {{ $pinjam->inventarisItem->kategori ?? '-' }} | {{ $pinjam->inventarisItem->lokasi ?? '-' }}
                            </p>
                        </div>
                        <span class="badge {{ $pinjam->status_badge_class }} fs-6">{{ $pinjam->status }}</span>
                    </div>
                </div>
                
                <div class="detail-body">
                    <div class="info-grid mb-4">
                        <div class="info-box">
                            <div class="info-label">Peminjam</div>
                            <div class="info-value"><strong>{{ $pinjam->borrower_name }}</strong></div>
                            @if($pinjam->email) <small class="text-muted d-block">{{ $pinjam->email }}</small> @endif
                            @if($pinjam->no_hp) <small class="text-muted d-block">{{ $pinjam->no_hp }}</small> @endif
                            @if($pinjam->user)
                                <small class="text-muted">{{ ucfirst($pinjam->user->role) }}</small>
                            @else
                                <small class="text-muted">Eksternal</small>
                            @endif
                        </div>
                        <div class="info-box">
                            <div class="info-label">Jumlah</div>
                            <div class="info-value">{{ $pinjam->jumlah ?? 1 }} Unit</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Tanggal Pinjam</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d F Y') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Tanggal Kembali</div>
                            <div class="info-value">{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d F Y') : '-' }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Lokasi Penggunaan</div>
                            <div class="info-value">{{ $pinjam->lokasi_label }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Diinputkan Oleh</div>
                            <div class="info-value">
                                @if($pinjam->isInputByAdmin())
                                    {{ $pinjam->createdBy->nama ?? 'Admin' }}
                                    <small class="text-muted d-block">(atas nama {{ $pinjam->borrower_name }})</small>
                                @else
                                    {{ $pinjam->borrower_name }}
                                    <small class="text-muted d-block">(input sendiri)</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="section-title">
                        <i class="bi bi-chat-left-text me-2"></i>Tujuan Peminjaman
                    </h5>
                    <p>{{ $pinjam->tujuan }}</p>
                    
                    @if($pinjam->catatan_admin)
                    <h5 class="section-title mt-4">
                        <i class="bi bi-sticky me-2"></i>Catatan Admin
                    </h5>
                    <div class="alert alert-warning">{{ $pinjam->catatan_admin }}</div>
                    @endif
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons mt-4">
                        @if($pinjam->canBeApproved())
                        <form action="{{ route('admin.pinjam-alat.approve', $pinjam->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Setujui peminjaman ini?')">
                                <i class="bi bi-check-circle me-2"></i>Setujui
                            </button>
                        </form>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle me-2"></i>Tolak
                        </button>
                        @endif
                        
                        @if($pinjam->canBeReturned())
                        <form action="{{ route('admin.pinjam-alat.return', $pinjam->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-info" onclick="return confirm('Tandai alat sudah dikembalikan?')">
                                <i class="bi bi-arrow-return-left me-2"></i>Tandai Dikembalikan
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.pinjam-alat.destroy', $pinjam->id) }}" method="POST" class="d-inline" id="deleteForm{{ $pinjam->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete({{ $pinjam->id }})">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Activity Log -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas</h5>
                </div>
                <div class="card-body">
                    @forelse($logs as $log)
                    <div class="log-item">
                        <div class="log-action">{{ $log->action_label }}</div>
                        <div class="log-user">oleh {{ $log->user->nama ?? 'System' }}</div>
                        <div class="log-time">{{ $log->created_at->format('d M Y H:i') }}</div>
                        @if($log->description)
                        <small class="text-muted">{{ $log->description }}</small>
                        @endif
                    </div>
                    @empty
                    <p class="text-muted text-center mb-0">Belum ada aktivitas tercatat</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.pinjam-alat.reject', $pinjam->id) }}" method="POST">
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
