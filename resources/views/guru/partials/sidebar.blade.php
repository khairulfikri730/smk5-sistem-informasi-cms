<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a class="navbar-brand" href="{{ route('guru.pinjam-alat.index') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo SMK" height="32">
            <span>SMK Negeri 5 Padang</span>
        </a>
    </div>
    
    <div class="menu-items">
        <ul>
            <li class="menu-label">
                <span class="menu-text">LABORATORIUM</span>
            </li>
            
            <li class="{{ request()->routeIs('guru.pinjam-alat.*') ? 'active' : '' }}">
                <a href="{{ route('guru.pinjam-alat.index') }}" data-title="Peminjaman Alat">
                    <i class="bi bi-box-seam"></i>
                    <span class="menu-text">Peminjaman Alat</span>
                </a>
            </li>
            
            <li class="{{ request()->routeIs('guru.pinjam-labor.*') ? 'active' : '' }}">
                <a href="{{ route('guru.pinjam-labor.index') }}" data-title="Peminjaman Ruangan">
                    <i class="bi bi-building"></i>
                    <span class="menu-text">Peminjaman Ruangan</span>
                </a>
            </li>

            <li class="menu-label mt-3">
                <span class="menu-text">LAINNYA</span>
            </li>
            
            <li>
                <a href="{{ route('sistem_akademik.dashboard') }}" data-title="Sistem Akademik">
                    <i class="bi bi-mortarboard"></i>
                    <span class="menu-text">Sistem Akademik</span>
                </a>
            </li>
            
            <li>
                <a href="{{ route('dashboard') }}" data-title="Beranda">
                    <i class="bi bi-house"></i>
                    <span class="menu-text">Beranda</span>
                </a>
            </li>
        </ul>
    </div>
</div>
