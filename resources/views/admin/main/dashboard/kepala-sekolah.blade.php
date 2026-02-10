@extends('admin.layouts.main')

@section('css')
<style>
    /* Reuse consistent dashboard styles */
    .dashboard-header { padding: 1.5rem 0; margin-bottom: 2rem; background-color: var(--bg-light); border-radius: var(--radius-lg); box-shadow: var(--shadow); }
    .dashboard-welcome { position: relative; padding: 2rem; background: linear-gradient(135deg, #1cc88a, #13855c); border-radius: var(--radius-lg); margin-bottom: 2rem; overflow: hidden; box-shadow: var(--shadow-lg); color: var(--text-light); }
    .dashboard-welcome::before { content: ''; position: absolute; top: 0; right: 0; width: 200px; height: 200px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; transform: translate(50%, -50%); }
    .stat-card { border-radius: var(--radius-lg); box-shadow: var(--shadow); padding: 1.5rem; background-color: var(--bg-light); height: 100%; border: none; transition: transform 0.3s ease; position: relative; display: flex; flex-direction: column; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    .stat-icon { font-size: 1.8rem; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; background-color: rgba(78, 205, 196, 0.15); color: var(--secondary); }
    .stat-value { font-size: 1.8rem; font-weight: 700; line-height: 1; margin-bottom: 0.5rem; color: var(--text-dark); }
    .stat-label { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0; }
    .section-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; }
    .section-title i { margin-right: 0.75rem; color: #1cc88a; }
    
    .approval-card { background-color: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 1.25rem; border-left: 4px solid #f6c23e; transition: transform 0.2s; }
    .approval-card:hover { transform: translateX(5px); }
    .approval-title { font-weight: 600; margin-bottom: 0.25rem; }
    .approval-meta { font-size: 0.85rem; color: var(--text-muted); }
    
    .fade-in-up { animation: fadeInUp 0.5s ease forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="dashboard-welcome fade-in-up">
        <div class="row">
            <div class="col-md-8">
                <h1>{{ $header }}</h1>
                <p class="user-info">{{ Auth::user()->nama }} &bullet; Kepala Sekolah</p>
                <p class="current-date">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                <p>Tinjauan strategis aset, persetujuan penghapusan, dan laporan anggaran laboratorium.</p>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end align-items-center">
                 <div style="font-size: 5rem; color: rgba(255,255,255,0.2);">
                    <i class="bi bi-bar-chart-steps"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <!-- Format currency needs helper, simplify for now -->
                <div class="stat-value">Rp {{ number_format($assetValueSummary['total_value'] / 1000000, 0, ',', '.') }} Jt</div>
                <p class="stat-label">Total Nilai Aset (Estimasi)</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-value">{{ $stats['total_aset'] }}</div>
                <p class="stat-label">Total Item Inventaris</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="stat-value">{{ $stats['pending_penghapusan'] + $stats['pending_peminjaman_eksternal'] + $stats['pending_pengadaan'] }}</div>
                <p class="stat-label">Menunggu Persetujuan</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.4s">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-activity"></i>
                </div>
                <div class="stat-value">{{ $stats['damage_rate_percentage'] }}%</div>
                <p class="stat-label">Tingkat Kerusakan Aset</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Persetujuan Pending -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-check-square text-warning me-2"></i> Persetujuan Pending</h5>
                </div>
                <div class="card-body">
                    @if($pendingDisposals->count() > 0 || count($pendingExternalBorrowings) > 0 || count($pendingProcurements) > 0)
                        
                        @foreach($pendingProcurements->take(3) as $procurement)
                            <div class="approval-card mb-3 fade-in-up" style="border-left-color: #36b9cc;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="approval-title">Pengadaan: {{ $procurement->nama_barang }}</div>
                                        <div class="approval-meta">
                                            <i class="bi bi-cart me-1"></i> {{ $procurement->jumlah }} Unit<br>
                                            <i class="bi bi-cash me-1"></i> Rp {{ number_format($procurement->estimasi_total_harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.kepala-sekolah.procurement-approvals') }}" class="btn btn-sm btn-info text-white">Review</a>
                                </div>
                            </div>
                        @endforeach
                        
                        @foreach($pendingDisposals->take(3) as $disposal)
                            <div class="approval-card mb-3 fade-in-up">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="approval-title">Penghapusan: {{ $disposal->nama_inventaris }}</div>
                                        <div class="approval-meta">
                                            <i class="bi bi-person me-1"></i> Diajukan oleh: {{ $disposal->disposalRecommendedBy->nama ?? 'Kepala Lab' }}<br>
                                            <i class="bi bi-calendar me-1"></i> {{ \Carbon\Carbon::parse($disposal->disposal_recommended_at)->format('d M Y') }}
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.kepala-sekolah.disposal-approvals') }}" class="btn btn-sm btn-warning text-white">Review</a>
                                </div>
                            </div>
                        @endforeach
                        
                        @foreach($pendingExternalBorrowings as $borrowing)
                            <div class="approval-card mb-3 fade-in-up" style="border-left-color: #4e73df;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="approval-title">Peminjaman Luar: {{ $borrowing->instansi ?? 'Pihak Luar' }}</div>
                                        <div class="approval-meta">
                                            <i class="bi bi-calendar-range me-1"></i> {{ \Carbon\Carbon::parse($borrowing->tanggal_pinjam)->format('d M') }} - {{ \Carbon\Carbon::parse($borrowing->tanggal_kembali)->format('d M Y') }}
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.kepala-sekolah.external-borrowing-approvals') }}" class="btn btn-sm btn-primary">Review</a>
                                </div>
                            </div>
                        @endforeach
                        
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-link text-decoration-none">Lihat Semua Persetujuan</a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-check2-circle text-success" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Tidak ada persetujuan yang tertunda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-graph-up text-primary me-2"></i> Laporan Strategis</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('admin.kepala-sekolah.global-report') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3 text-primary">
                                    <i class="bi bi-file-earmark-bar-graph fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Laporan Global Laboratorium</h6>
                                    <small class="text-muted">Ringkasan menyeluruh kondisi sarana</small>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        
                        <a href="{{ route('admin.kepala-sekolah.budget-report') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3 text-success">
                                    <i class="bi bi-cash-stack fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Laporan Anggaran & Aset</h6>
                                    <small class="text-muted">Analisis nilai aset dan estimasi perbaikan</small>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Critical Damages Notification -->
            @if($criticalDamages->count() > 0)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Perhatian: Kerusakan Aset</h5>
                    <span class="badge bg-white text-danger">{{ $criticalDamages->count() }} Isu</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($criticalDamages->take(3) as $damage)
                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold text-danger">{{ $damage->inventaris->nama_inventaris ?? 'Aset Tidak Dikenal' }}</div>
                                    <div class="small text-muted mb-1">{{ $damage->tingkat_kerusakan == 'berat' ? 'Rusak Berat' : 'Rusak Sedang' }}</div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $damage->inventaris->lokasi ?? '-' }}</div>
                                </div>
                                <span class="badge bg-light text-dark border">{{ $damage->created_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    <div class="card-footer bg-white text-center border-0 py-3">
                        <a href="{{ route('admin.kelola.laporan') }}" class="text-danger fw-bold text-decoration-none">Lihat Semua Kerusakan</a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
