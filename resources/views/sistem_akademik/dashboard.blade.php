@extends('sistem_akademik.layouts.main')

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
    
    .announcement-card {
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        border: none;
    }
    
    .announcement-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    
    .announcement-item {
        padding: 1.25rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        transition: background-color 0.2s ease;
    }
    
    .announcement-item:last-child {
        border-bottom: none;
    }
    
    .announcement-item:hover {
        background-color: var(--bg-gray);
    }
    
    .announcement-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(78, 205, 196, 0.15);
        color: var(--secondary);
        flex-shrink: 0;
    }
    
    .announcement-date {
        display: inline-block;
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }
    
    .announcement-title {
        font-weight: 600;
        margin-bottom: 0.35rem;
        color: var(--primary);
    }
    
    .announcement-content {
        font-size: 0.95rem;
        color: var(--text-muted);
        margin-bottom: 0;
        line-height: 1.5;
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
    
    .view-all {
        font-size: 0.9rem;
        color: var(--secondary);
        display: flex;
        align-items: center;
        transition: transform 0.2s ease;
    }
    
    .view-all:hover {
        transform: translateX(3px);
    }
    
    .view-all i {
        margin-left: 0.35rem;
        font-size: 0.8rem;
    }
    
    .empty-state {
        padding: 3rem 1.5rem;
        text-align: center;
    }
    
    .empty-icon {
        font-size: 3rem;
        color: var(--bg-gray);
        margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
        .dashboard-welcome {
            padding: 1.5rem;
        }
        
        .quick-actions {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 576px) {
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .view-all {
            margin-top: 0.5rem;
        }
    }
    
    /* Animation classes */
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
                <h1>Selamat Datang di Sistem Akademik</h1>
                <p class="user-info">{{ Auth::user()->nama }} &bullet; {{ ucfirst(Auth::user()->role) }}</p>
                <p class="current-date">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end align-items-center">
                <img src="{{ asset('assets/images/dashboard-illustration.png') }}" alt="Dashboard" class="img-fluid" style="max-height: 130px;">
            </div>
        </div>
    </div>
    
    <!-- Admin Stats Section -->
    @if(Auth::user()->role == 'super_admin' || Auth::user()->role == 'admin_sa')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value">{{ App\Models\Siswa::count() }}</div>
                <p class="stat-label">Total Siswa</p>
                <a href="{{ route('sistem_akademik.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div class="stat-value">{{ App\Models\User::where('role', 'guru')->count() }}</div>
                <p class="stat-label">Total Guru</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="stat-value">{{ App\Models\Course::count() }}</div>
                <p class="stat-label">Total Course</p>
                <a href="{{ route('sistem_akademik.course.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card fade-in-up" style="animation-delay: 0.4s">
                <div class="stat-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-value">{{ App\Models\Kelas::count() }}</div>
                <p class="stat-label">Total Kelas</p>
                <a href="{{ route('sistem_akademik.kelas.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Student Stats Section -->
    @if(Auth::user()->role == 'siswa' && Auth::user()->siswa)
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="stat-value">{{ Auth::user()->siswa->courses()->count() }}</div>
                <p class="stat-label">Course Saya</p>
                <a href="{{ route('sistem_akademik.course.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="stat-value">
                    {{ Auth::user()->siswa->spp ? Auth::user()->siswa->spp->where('status_pembayaran', 'Lunas')->count() : 0 }}/12
                </div>
                <p class="stat-label">SPP Terbayar</p>
                <a href="{{ route('sistem_akademik.spp.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value">{{ Auth::user()->siswa->courses()->where('hari', \Carbon\Carbon::now()->locale('id')->isoFormat('dddd'))->count() }}</div>
                <p class="stat-label">Jadwal Hari Ini</p>
            </div>
        </div>
    </div>
    @elseif(Auth::user()->role == 'siswa' && !Auth::user()->siswa)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Perhatian:</strong> Data siswa Anda belum lengkap. Silahkan lengkapi profil Anda terlebih dahulu.
    </div>
    @endif
    
    <!-- Teacher Stats Section -->
    @if(Auth::user()->role == 'guru')
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
                <div class="stat-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="stat-value">{{ App\Models\Course::where('guru_id', Auth::user()->id)->count() }}</div>
                <p class="stat-label">Course Saya</p>
                <a href="{{ route('sistem_akademik.course.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 mb-4 mb-md-0">
            <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value">
                    {{ App\Models\Siswa::whereHas('courses', function($query) {
                        $query->where('guru_id', Auth::user()->id);
                    })->count() }}
                </div>
                <p class="stat-label">Total Siswa</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value">{{ App\Models\Course::where('guru_id', Auth::user()->id)->where('hari', \Carbon\Carbon::now()->locale('id')->isoFormat('dddd'))->count() }}</div>
                <p class="stat-label">Jadwal Hari Ini</p>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Quick Actions -->
    <div class="section-header">
        <h2 class="section-title"><i class="bi bi-lightning-charge"></i> Aksi Cepat</h2>
    </div>
    
    <div class="quick-actions mb-4">
        @if(Auth::user()->role == 'super_admin' || Auth::user()->role == 'admin_sa')
            <a href="{{ route('sistem_akademik.course.create') }}" class="action-card fade-in-up" style="animation-delay: 0.1s">
                <div class="action-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div class="action-title">Tambah Course</div>
            </a>
            <a href="{{ route('sistem_akademik.create') }}" class="action-card fade-in-up" style="animation-delay: 0.2s">
                <div class="action-icon">
                    <i class="bi bi-person-plus"></i>
                </div>
                <div class="action-title">Tambah Siswa</div>
            </a>
            <a href="{{ route('sistem_akademik.kelas.create') }}" class="action-card fade-in-up" style="animation-delay: 0.3s">
                <div class="action-icon">
                    <i class="bi bi-building-add"></i>
                </div>
                <div class="action-title">Tambah Kelas</div>
            </a>
            <a href="{{ route('sistem_akademik.berita.create') }}" class="action-card fade-in-up" style="animation-delay: 0.4s">
                <div class="action-icon">
                    <i class="bi bi-megaphone"></i>
                </div>
                <div class="action-title">Buat Pengumuman</div>
            </a>
        @elseif(Auth::user()->role == 'guru')
            <a href="{{ route('sistem_akademik.course.index') }}" class="action-card fade-in-up" style="animation-delay: 0.1s">
                <div class="action-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="action-title">Lihat Course</div>
            </a>
            <a href="{{ route('sistem_akademik.profile') }}" class="action-card fade-in-up" style="animation-delay: 0.2s">
                <div class="action-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="action-title">Profil Saya</div>
            </a>
            <a href="{{ route('sistem_akademik.mataPelajaran.index') }}" class="action-card fade-in-up" style="animation-delay: 0.3s">
                <div class="action-icon">
                    <i class="bi bi-book"></i>
                </div>
                <div class="action-title">Mata Pelajaran</div>
            </a>
        @elseif(Auth::user()->role == 'siswa')
            <a href="{{ route('sistem_akademik.course.index') }}" class="action-card fade-in-up" style="animation-delay: 0.1s">
                <div class="action-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="action-title">Lihat Course</div>
            </a>
            <a href="{{ route('sistem_akademik.spp.index') }}" class="action-card fade-in-up" style="animation-delay: 0.2s">
                <div class="action-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="action-title">Lihat SPP</div>
            </a>
            <a href="{{ route('sistem_akademik.profile') }}" class="action-card fade-in-up" style="animation-delay: 0.3s">
                <div class="action-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="action-title">Profil Saya</div>
            </a>
        @endif
    </div>
    
    <!-- Announcements -->
    <div class="section-header">
        <h2 class="section-title"><i class="bi bi-newspaper"></i> Pengumuman Terbaru</h2>
        @if(Auth::user()->role == 'super_admin' || Auth::user()->role == 'admin_sa')
            <a href="{{ route('sistem_akademik.berita.index') }}" class="view-all">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        @endif
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="announcement-card fade-in-up" style="animation-delay: 0.5s;">
                <div class="card-body p-0">
                    @if(isset($berita) && $berita->count() > 0)
                        @foreach($berita as $item)
                        <div class="announcement-item d-flex align-items-start">
                            <div class="announcement-icon me-3">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            <div>
                                <span class="announcement-date">{{ $item->created_at->locale('id')->isoFormat('D MMMM Y') }}</span>
                                <h5 class="announcement-title">{{ $item->judul }}</h5>
                                <p class="announcement-content">{{ Str::limit($item->konten, 150) }}</p>
                                @if(strlen($item->konten) > 150)
                                    <a href="#" class="text-secondary small">Baca selengkapnya</a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            <h5>Belum ada pengumuman</h5>
                            <p class="text-muted">Pengumuman terbaru akan muncul di sini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Tambahkan staggered animation untuk elemen-elemen yang memiliki animation-delay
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