@extends('admin.layouts.main')

@section('css')
<style>
    /* Reuse consistent dashboard styles */
    .dashboard-header { padding: 1.5rem 0; margin-bottom: 2rem; background-color: var(--bg-light); border-radius: var(--radius-lg); box-shadow: var(--shadow); }
    .dashboard-welcome { position: relative; padding: 2rem; background: #ffffff; border-radius: var(--radius-lg); margin-bottom: 2rem; overflow: hidden; box-shadow: var(--shadow-lg); color: #000000; border-left: 5px solid var(--primary); }
    .dashboard-welcome::before { content: ''; position: absolute; top: 0; right: 0; width: 200px; height: 200px; background: rgba(0, 0, 0, 0.03); border-radius: 50%; transform: translate(50%, -50%); }
    .stat-card { border-radius: var(--radius-lg); box-shadow: var(--shadow); padding: 1.5rem; background-color: var(--bg-light); height: 100%; border: none; transition: transform 0.3s ease; position: relative; display: flex; flex-direction: column; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    .stat-icon { font-size: 1.8rem; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; background-color: rgba(78, 205, 196, 0.15); color: var(--secondary); }
    .stat-value { font-size: 1.8rem; font-weight: 700; line-height: 1; margin-bottom: 0.5rem; color: var(--text-dark); }
    .stat-label { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0; }
    
    .schedule-timeline { position: relative; padding-left: 2rem; border-left: 2px solid var(--border-color); }
    .schedule-item { position: relative; margin-bottom: 1.5rem; }
    .schedule-item::before { content: ''; position: absolute; left: -2.4rem; top: 0.2rem; width: 12px; height: 12px; border-radius: 50%; background-color: var(--primary); border: 2px solid white; box-shadow: 0 0 0 2px var(--primary-light); }
    .schedule-time { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.25rem; }
    .schedule-card { background-color: white; border-radius: var(--radius-md); padding: 1rem; box-shadow: var(--shadow-sm); border-left: 4px solid var(--primary); }
    .schedule-subject { font-weight: 600; font-size: 1rem; margin-bottom: 0.25rem; }
    .schedule-details { font-size: 0.9rem; color: var(--text-muted); }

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
                <p class="user-info">{{ Auth::user()->nama }} &bullet; Wakasek Akademik</p>
                <p class="current-date">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                <p>Monitor jadwal praktikum, evaluasi penggunaan lab, dan pastikan kelancaran akademik.</p>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end align-items-center">
                 <div style="font-size: 5rem; color: rgba(0,0,0,0.1);">
                    <i class="bi bi-mortarboard"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="stat-value">{{ $stats['jadwal_hari_ini'] }}</div>
                <p class="stat-label">Sesi Praktikum Hari Ini</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-value">{{ $stats['laboratorium_aktif'] }} / {{ $stats['total_laboratorium'] }}</div>
                <p class="stat-label">Lab Tersedia</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-value">{{ $stats['jadwal_minggu_ini'] }}</div>
                <p class="stat-label">Total Sesi Minggu Ini</p>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card fade-in-up" style="animation-delay: 0.4s">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-cone-striped"></i>
                </div>
                <div class="stat-value">{{ $stats['gangguan_praktikum'] }}</div>
                <p class="stat-label">Gangguan Fasilitas</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Jadwal Hari Ini -->
        <div class="col-lg-5 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i> Jadwal Hari Ini</h5>
                    <a href="{{ route('admin.wakasek.schedule') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Mingguan</a>
                </div>
                <div class="card-body">
                    @if($todaySchedule->count() > 0)
                        <div class="schedule-timeline mt-3">
                            @foreach($todaySchedule as $jadwal)
                                <div class="schedule-item fade-in-up">
                                    <div class="schedule-time">
                                        <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}
                                    </div>
                                    <div class="schedule-card" style="border-left-color: {{ ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'][$loop->index % 5] }};">
                                        <div class="d-flex justify-content-between">
                                            <div class="schedule-subject">{{ $jadwal->keperluan }}</div>
                                        </div>
                                        <div class="schedule-details text-muted mt-1">
                                            <i class="bi bi-geo-alt me-1"></i> {{ $jadwal->labor->nama_labor ?? 'Lab Umum' }}
                                        </div>
                                        <div class="schedule-details mt-1">
                                            <i class="bi bi-person me-1"></i> {{ $jadwal->user->nama ?? 'Guru Pengampu' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-calendar-x empty-icon text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Tidak ada jadwal praktikum hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Intensitas Penggunaan Section -->
        <div class="col-lg-7 mb-4">
            <!-- Lab Usage Intensity -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill text-info me-2"></i> Intensitas Penggunaan Bulan Ini</h5>
                    <a href="{{ route('admin.wakasek.usage-intensity') }}" class="btn btn-sm btn-outline-info rounded-pill">Detail</a>
                </div>
                <div class="card-body">
                    @foreach($labUsageIntensity->take(5) as $lab)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-medium">{{ $lab->nama_labor }}</span>
                                <span class="small text-muted">{{ $lab->jadwal_count }} Sesi ({{ $lab->usage_percentage }}%)</span>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 5px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $lab->usage_percentage }}%" 
                                     aria-valuenow="{{ $lab->usage_percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Guru Teraktif -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-video3 text-success me-2"></i> Guru Paling Aktif (Bulan Ini)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Nama Guru</th>
                                    <th class="text-center">Total Sesi</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacherUsageSummary as $usage)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-success bg-opacity-10 text-success rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                    {{ substr($usage->user->nama ?? '?', 0, 1) }}
                                                </div>
                                                <span class="fw-medium">{{ $usage->user->nama ?? 'Unknown' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary rounded-pill">{{ $usage->total_penggunaan }}</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.wakasek.schedule', ['guru_id' => $usage->user_id]) }}" class="btn btn-sm btn-light text-primary">
                                                <i class="bi bi-search"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
