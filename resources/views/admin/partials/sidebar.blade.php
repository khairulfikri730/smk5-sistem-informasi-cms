<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a class="navbar-brand" href="{{ route('lab.dashboard') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo SMK" height="32">
            <span>Sistem Laboratorium</span>
        </a>
    </div>
    
    <div class="menu-items">
        <ul>
            @php $user = Auth::user(); @endphp
            
            <li class="{{ request()->routeIs('lab.dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('admin.kepala-lab.dashboard') || request()->routeIs('admin.wakasek.dashboard') || request()->routeIs('admin.kepala-sekolah.dashboard') ? 'active' : '' }}">
                <a href="{{ route('lab.dashboard') }}" data-title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            
            {{-- Menu Operasional (Admin, Teknisi) --}}
            @if($user->canInputOperasional() || $user->isKepalaLab())
                <li class="menu-header small text-uppercase text-muted mt-3 mb-1 px-3">Operasional</li>
                
                <li class="{{ request()->routeIs('admin.labor.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.labor.index') }}" data-title="Laboratorium">
                        <i class="bi bi-building"></i>
                        <span class="menu-text">Data Laboratorium</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.jadwal.index') }}" data-title="Jadwal">
                        <i class="bi bi-calendar-week"></i>
                        <span class="menu-text">Jadwal Praktikum</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.inventaris.*') || request()->routeIs('admin.kelola.inv') ? 'active' : '' }}">
                    <a href="{{ route('admin.inventaris.index') }}" data-title="Inventaris">
                        <i class="bi bi-tools"></i>
                        <span class="menu-text">Inventaris Alat</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.kategoris.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.kategoris.index') }}" data-title="Kategori">
                        <i class="bi bi-tags"></i>
                        <span class="menu-text">Kategori Inventaris</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.bahan.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.bahan.index') }}" data-title="Bahan">
                        <i class="bi bi-basket2"></i>
                        <span class="menu-text">Bahan Habis Pakai</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.pinjam-alat.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pinjam-alat.index') }}" data-title="Peminjaman Alat">
                        <i class="bi bi-arrow-left-right"></i>
                        <span class="menu-text">Peminjaman Alat</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.pinjam-labor.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pinjam-labor.index') }}" data-title="Peminjaman Ruangan">
                        <i class="bi bi-door-open"></i>
                        <span class="menu-text">Peminjaman Ruangan</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kelola.laporan') ? 'active' : '' }}">
                    <a href="{{ route('admin.kelola.laporan') }}" data-title="Laporan">
                        <i class="bi bi-journal-text"></i>
                        <span class="menu-text">Laporan Kerusakan</span>
                    </a>
                </li>
            @endif

            {{-- Menu Kepala Laboratorium --}}
            @if($user->isKepalaLab())
                <li class="menu-header small text-uppercase text-muted mt-3 mb-1 px-3">Kepala Lab</li>
                
                <li class="{{ request()->routeIs('admin.kepala-lab.equipment-actions') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-lab.equipment-actions') }}" data-title="Tindak Lanjut Alat">
                        <i class="bi bi-box-seam"></i>
                        <span class="menu-text">Tindak Lanjut Alat</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kepala-lab.repair-recommendations') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-lab.repair-recommendations') }}" data-title="Rekomendasi Perbaikan">
                        <i class="bi bi-wrench"></i>
                        <span class="menu-text">Rek. Perbaikan</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kepala-lab.procurement-recommendations') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-lab.procurement-recommendations') }}" data-title="Rekomendasi Pengadaan">
                        <i class="bi bi-cart-plus"></i>
                        <span class="menu-text">Rek. Pengadaan</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kepala-lab.disposal-recommendations') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-lab.disposal-recommendations') }}" data-title="Rekomendasi Penghapusan">
                        <i class="bi bi-trash"></i>
                        <span class="menu-text">Rek. Penghapusan</span>
                    </a>
                </li>
            @endif

            {{-- Menu Wakasek Akademik --}}
            @if($user->isWakasekAkademik())
                <li class="menu-header small text-uppercase text-muted mt-3 mb-1 px-3">Akademik</li>
                
                <li class="{{ request()->routeIs('admin.wakasek.schedule') ? 'active' : '' }}">
                    <a href="{{ route('admin.wakasek.schedule') }}" data-title="Monitor Jadwal">
                        <i class="bi bi-calendar-check"></i>
                        <span class="menu-text">Monitor Jadwal</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.wakasek.usage-intensity') ? 'active' : '' }}">
                    <a href="{{ route('admin.wakasek.usage-intensity') }}" data-title="Intensitas Penggunaan">
                        <i class="bi bi-bar-chart-line"></i>
                        <span class="menu-text">Intensitas Lab</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.wakasek.class-usage') ? 'active' : '' }}">
                    <a href="{{ route('admin.wakasek.class-usage') }}" data-title="Laporan Kelas/Guru">
                        <i class="bi bi-people"></i>
                        <span class="menu-text">Laporan Kelas/Guru</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.wakasek.academic-report') ? 'active' : '' }}">
                    <a href="{{ route('admin.wakasek.academic-report') }}" data-title="Laporan Akademik">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span class="menu-text">Laporan Akademik</span>
                    </a>
                </li>
            @endif

            {{-- Menu Kepala Sekolah --}}
            @if($user->isKepalaSekolah())
                <li class="menu-header small text-uppercase text-muted mt-3 mb-1 px-3">Kepala Sekolah</li>
                
                <li class="{{ request()->routeIs('admin.kepala-sekolah.global-report') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-sekolah.global-report') }}" data-title="Laporan Global">
                        <i class="bi bi-globe"></i>
                        <span class="menu-text">Laporan Global</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kepala-sekolah.disposal-approvals') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-sekolah.disposal-approvals') }}" data-title="Persetujuan Penghapusan">
                        <i class="bi bi-trash-fill"></i>
                        <span class="menu-text">Approve Penghapusan</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.kepala-sekolah.procurement-approvals') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-sekolah.procurement-approvals') }}" data-title="Persetujuan Pengadaan">
                        <i class="bi bi-cart-check-fill"></i>
                        <span class="menu-text">Approve Pengadaan</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.kepala-sekolah.external-borrowing-approvals') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-sekolah.external-borrowing-approvals') }}" data-title="Persetujuan Eksternal">
                        <i class="bi bi-person-check-fill"></i>
                        <span class="menu-text">Approve Eksternal</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('admin.kepala-sekolah.budget-report') ? 'active' : '' }}">
                    <a href="{{ route('admin.kepala-sekolah.budget-report') }}" data-title="Anggaran">
                        <i class="bi bi-cash-coin"></i>
                        <span class="menu-text">Laporan Anggaran</span>
                    </a>
                </li>
            @endif

            {{-- Menu Admin (Settings & Logs) --}}
            @if($user->isSuperAdmin())
                <li class="menu-header small text-uppercase text-muted mt-3 mb-1 px-3">Admin</li>
                
                <li class="{{ request()->routeIs('admin.activity-log.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activity-log.index') }}" data-title="Activity Log">
                        <i class="bi bi-clock-history"></i>
                        <span class="menu-text">Activity Log</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.lab-settings.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.lab-settings.index') }}" data-title="Pengaturan">
                        <i class="bi bi-gear"></i>
                        <span class="menu-text">Pengaturan Lab</span>
                    </a>
                </li>
            @endif
            
            {{-- Menu Siswa --}}
            @if($user->role == 'siswa')
                <li class="{{ request()->routeIs('siswa.labor.*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.labor.index') }}" data-title="Laboratorium">
                        <i class="bi bi-building"></i>
                        <span class="menu-text">Laboratorium</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('siswa.jadwal.*') ? 'active' : '' }}">
                    <a href="{{ route('siswa.jadwal.index') }}" data-title="Jadwal">
                        <i class="bi bi-calendar-week"></i>
                        <span class="menu-text">Jadwal</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</div>