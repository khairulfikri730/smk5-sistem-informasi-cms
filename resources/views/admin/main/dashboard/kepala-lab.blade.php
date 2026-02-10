@extends('admin.layouts.main')

@section('css')
<style>
    .dashboard-header {
        position: relative;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        background-color: var(--bg-light);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
    }
    
    .dashboard-welcome {
        position: relative;
        padding: 2rem;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        color: var(--text-light);
    }
    
    .dashboard-welcome::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }
    
    .dashboard-welcome::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        transform: translate(-30%, 30%);
    }
    
    .stat-card {
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 1.5rem;
        background-color: var(--bg-light);
        height: 100%;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-icon {
        font-size: 1.8rem;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        background-color: rgba(78, 205, 196, 0.15);
        color: var(--secondary);
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }
    
    .stat-label {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .action-card {
        text-align: center;
        padding: 1.25rem 1rem;
        border-radius: var(--radius-lg);
        background-color: var(--bg-light);
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        height: 100%;
        display: block;
        text-decoration: none;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        background-color: var(--secondary-light);
    }
    
    .action-card:hover .action-icon {
        background-color: var(--secondary);
        color: white;
    }
    
    .action-icon {
        font-size: 1.5rem;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        background-color: var(--bg-gray);
        color: var(--primary);
        transition: all 0.3s ease;
    }
    
    .action-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: var(--text-dark);
    }
    
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 0.75rem;
        color: var(--secondary);
    }
    
    .fade-in-up {
        animation: fadeInUp 0.5s ease forwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .dashboard-welcome h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    
    .dashboard-welcome p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .dashboard-welcome .user-info {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .dashboard-welcome .current-date {
        font-size: 0.95rem;
        opacity: 0.8;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="dashboard-welcome fade-in-up">
        <div class="row">
            <div class="col-md-8">
                <h1>{{ $header }}</h1>
                <p class="user-info">{{ Auth::user()->nama }} &bullet; Kepala Laboratorium</p>
                <p class="current-date">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                <p>Pantau kondisi peralatan, setujui perbaikan, dan kelola aset laboratorium.</p>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end align-items-center">
                 <div style="font-size: 5rem; color: rgba(255,255,255,0.2);">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div class="row mb-4">
        <!-- Asset Stats -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-value">{{ $stats['total_aset'] }}</div>
                <p class="stat-label">Total Aset</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-value">{{ $stats['kondisi_baik'] }}</div>
                <p class="stat-label">Kondisi Baik</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="stat-value">{{ $stats['perlu_perhatian'] }}</div>
                <p class="stat-label">Perlu Perbaikan</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.4s">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clipboard-pulse"></i>
                </div>
                <div class="stat-value">{{ $stats['laporan_baru'] }}</div>
                <p class="stat-label">Laporan Baru</p>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="section-header">
        <h5 class="section-title"><i class="bi bi-lightning-charge"></i> Tindakan Cepat</h5>
    </div>
    
    <div class="quick-actions">
        <a href="{{ route('admin.kepala-lab.repair-recommendations') }}" class="action-card fade-in-up" style="animation-delay: 0.1s">
            <div class="action-icon">
                <i class="bi bi-wrench-adjustable"></i>
            </div>
            <p class="action-title">Rekomendasi Perbaikan</p>
        </a>
        
        <a href="{{ route('admin.kepala-lab.disposal-recommendations') }}" class="action-card fade-in-up" style="animation-delay: 0.2s">
            <div class="action-icon">
                <i class="bi bi-trash"></i>
            </div>
            <p class="action-title">Rekomendasi Penghapusan</p>
        </a>
        
        <a href="{{ route('admin.kelola.laporan') }}" class="action-card fade-in-up" style="animation-delay: 0.3s">
            <div class="action-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <p class="action-title">Tinjau Laporan</p>
        </a>
        
        <a href="{{ route('admin.inventaris.index') }}" class="action-card fade-in-up" style="animation-delay: 0.4s">
            <div class="action-icon">
                <i class="bi bi-list-ul"></i>
            </div>
            <p class="action-title">Lihat Inventaris</p>
        </a>
    </div>
    
    <div class="row">
        <!-- Monitoring Kerusakan -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-circle text-danger me-2"></i> Laporan Perlu Tindak Lanjut</h5>
                    <a href="{{ route('admin.kelola.laporan') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Tanggal</th>
                                    <th>Pelapor</th>
                                    <th>Barang</th>
                                    <th>Kondisi</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingReports as $report)
                                <tr>
                                    <td class="ps-4">
                                        <span class="text-muted small">{{ \Carbon\Carbon::parse($report->tanggal)->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                {{ substr($report->user->nama ?? '?', 0, 1) }}
                                            </div>
                                            <span class="fw-medium">{{ $report->user->nama ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $report->inventaris->nama_inventaris ?? '-' }}</td>
                                    <td>
                                        @if($report->tingkat_kerusakan == 'ringan')
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill">Ringan</span>
                                        @elseif($report->tingkat_kerusakan == 'sedang')
                                            <span class="badge bg-orange bg-opacity-10 text-orange px-3 rounded-pill" style="color: #fd7e14; background-color: rgba(253, 126, 20, 0.1);">Sedang</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">Berat</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.kelola.laporan') }}" class="btn btn-sm btn-light text-primary">
                                            <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Tidak ada laporan yang perlu tindak lanjut.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2"></i> Ringkasan Kondisi</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mb-4" style="height: 200px;">
                        <!-- Placeholder for Chart -->
                        <div class="position-relative text-center" style="width: 150px; height: 150px;">
                             <svg viewBox="0 0 36 36" class="d-block w-100">
                                <path class="circle-bg"
                                  d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none"
                                  stroke="#eee"
                                  stroke-width="3"
                                />
                                @php
                                    $percentGood = $stats['total_aset'] > 0 ? ($stats['kondisi_baik'] / $stats['total_aset']) * 100 : 0;
                                    $dashArray = "$percentGood, 100";
                                @endphp
                                <path class="circle"
                                  stroke-dasharray="{{ $dashArray }}"
                                  d="M18 2.0845
                                    a 15.9155 15.9155 0 0 1 0 31.831
                                    a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none"
                                  stroke="var(--primary)"
                                  stroke-width="3"
                                />
                              </svg>
                              <div class="position-absolute top-50 start-50 translate-middle">
                                  <h3 class="fw-bold mb-0">{{ round($percentGood) }}%</h3>
                                  <small class="text-muted">Baik</small>
                              </div>
                        </div>
                    </div>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <span><i class="bi bi-circle-fill text-success fs-6 me-2"></i>Kondisi Baik</span>
                            <span class="fw-bold">{{ $stats['kondisi_baik'] }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                            <span><i class="bi bi-circle-fill text-danger fs-6 me-2"></i>Rusak</span>
                            <span class="fw-bold">{{ $stats['perlu_perhatian'] }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('admin.inventaris.index') }}" class="btn btn-outline-secondary w-100">Analisis Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fadeElements = document.querySelectorAll('.fade-in-up');
        fadeElements.forEach(element => {
            element.style.opacity = '0';
            setTimeout(() => {
                element.style.opacity = '1';
            }, 100);
        });
    });
</script>
@endsection
