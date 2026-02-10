@extends('guru.layouts.main')

@section('css')
<style>
    .detail-card {
        border-radius: var(--radius);
        background-color: #fff;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .detail-header {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        color: #fff;
        padding: 2rem;
    }
    
    .detail-header h3 {
        margin-bottom: 0.5rem;
    }
    
    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .badge-menunggu { background-color: rgba(255,255,255,0.2); color: #fff; }
    .badge-disetujui { background-color: #198754; color: #fff; }
    .badge-ditolak { background-color: #dc3545; color: #fff; }
    .badge-selesai { background-color: #0dcaf0; color: #212529; }
    
    .detail-body {
        padding: 2rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    .info-box {
        background-color: #f8f9fa;
        border-radius: var(--radius);
        padding: 1rem;
    }
    
    .info-box-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }
    
    .info-box-value {
        font-size: 1rem;
        font-weight: 500;
        color: var(--text-dark);
    }
    
    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--secondary-light);
    }
    
    .alert-admin {
        background-color: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 1rem;
        border-radius: 0 var(--radius) var(--radius) 0;
    }
    
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e0e0e0;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 1rem;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.5rem;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: var(--secondary);
    }
    
    .timeline-date {
        font-size: 0.75rem;
        color: var(--text-muted);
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
            <h1 class="page-title">{{ $header }}</h1>
            <p class="text-muted">Peminjaman #{{ $pinjam->id }}</p>
        </div>
        <a href="{{ route('guru.pinjam-labor.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="detail-card">
        <div class="detail-header">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h3>{{ $pinjam->labor->nama_labor ?? 'Ruangan Lab' }}</h3>
                    <p class="mb-0 opacity-75">
                        @if($pinjam->labor)
                            Kapasitas: {{ $pinjam->labor->kapasitas ?? '-' }} orang
                        @endif
                    </p>
                </div>
                <span class="status-badge badge-{{ strtolower($pinjam->status) }}">
                    {{ $pinjam->status }}
                </span>
            </div>
        </div>
        
        <div class="detail-body">
            <!-- Info Grid -->
            <div class="info-grid mb-4">
                <div class="info-box">
                    <div class="info-box-label">Tanggal</div>
                    <div class="info-box-value">{{ \Carbon\Carbon::parse($pinjam->tanggal)->format('d F Y') }}</div>
                </div>
                <div class="info-box">
                    <div class="info-box-label">Waktu</div>
                    <div class="info-box-value">{{ $pinjam->waktu }}</div>
                </div>
                <div class="info-box">
                    <div class="info-box-label">Peminjam</div>
                    <div class="info-box-value">{{ $pinjam->nama ?? Auth::user()->nama }}</div>
                </div>
                <div class="info-box">
                    <div class="info-box-label">Status</div>
                    <div class="info-box-value">{{ $pinjam->status }}</div>
                </div>
            </div>
            
            <!-- Keperluan -->
            <h5 class="section-title">
                <i class="bi bi-chat-left-text me-2"></i>Keperluan
            </h5>
            <p class="mb-4">{{ $pinjam->keperluan }}</p>
            
            <!-- Admin Note -->
            @if($pinjam->catatan_admin)
            <h5 class="section-title">
                <i class="bi bi-sticky me-2"></i>Catatan dari Admin
            </h5>
            <div class="alert-admin mb-4">
                {{ $pinjam->catatan_admin }}
            </div>
            @endif
            
            <!-- Timeline -->
            <h5 class="section-title mt-4">
                <i class="bi bi-clock-history me-2"></i>Riwayat
            </h5>
            <div class="timeline">
                <div class="timeline-item">
                    <strong>Pengajuan Dibuat</strong>
                    <div class="timeline-date">{{ $pinjam->created_at->format('d M Y H:i') }}</div>
                </div>
                
                @if($pinjam->status == 'Disetujui')
                <div class="timeline-item">
                    <strong>Disetujui</strong>
                    <div class="timeline-date">{{ $pinjam->updated_at->format('d M Y H:i') }}</div>
                </div>
                @elseif($pinjam->status == 'Ditolak')
                <div class="timeline-item">
                    <strong>Ditolak</strong>
                    <div class="timeline-date">{{ $pinjam->updated_at->format('d M Y H:i') }}</div>
                </div>
                @elseif($pinjam->status == 'Selesai')
                <div class="timeline-item">
                    <strong>Selesai</strong>
                    <div class="timeline-date">{{ $pinjam->updated_at->format('d M Y H:i') }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
