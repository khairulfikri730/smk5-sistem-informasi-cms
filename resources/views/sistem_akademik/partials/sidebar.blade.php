<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo SMK" height="32">
            <span>Sistem Akademik</span>
        </a>
    </div>
    
    <div class="menu-items">
        <ul>
            <li class="{{ request()->routeIs('sistem_akademik.dashboard') ? 'active' : '' }}">
                <a href="{{ route('sistem_akademik.dashboard') }}" data-title="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            
            @if(Auth::user()->role == 'super_admin' || Auth::user()->role == 'admin_sa')
                <li class="{{ request()->routeIs('sistem_akademik.berita.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.berita.index') }}" data-title="Kelola Berita">
                        <i class="bi bi-newspaper"></i>
                        <span class="menu-text">Kelola Berita</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.index', 'sistem_akademik.create', 'sistem_akademik.edit') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.index') }}" data-title="Kelola Siswa">
                        <i class="bi bi-people"></i>
                        <span class="menu-text">Kelola Siswa</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.kelas.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.kelas.index') }}" data-title="Kelola Kelas">
                        <i class="bi bi-building"></i>
                        <span class="menu-text">Kelola Kelas</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.mataPelajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.mataPelajaran.index') }}" data-title="Kelola Mata Pelajaran">
                        <i class="bi bi-book"></i>
                        <span class="menu-text">Kelola Mata Pelajaran</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.spp.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.spp.index') }}" data-title="Kelola SPP">
                        <i class="bi bi-cash-coin"></i>
                        <span class="menu-text">Kelola SPP</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.course.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.course.index') }}" data-title="Kelola Course">
                        <i class="bi bi-journal-text"></i>
                        <span class="menu-text">Kelola Course</span>
                    </a>
                </li>
            @endif
            
            @if(Auth::user()->role == 'guru')
                <li class="{{ request()->routeIs('sistem_akademik.course.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.course.index') }}" data-title="Course Saya">
                        <i class="bi bi-journal-text"></i>
                        <span class="menu-text">Course Saya</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.mataPelajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.mataPelajaran.index') }}" data-title="Mata Pelajaran">
                        <i class="bi bi-book"></i>
                        <span class="menu-text">Mata Pelajaran</span>
                    </a>
                </li>
            @endif
            
            @if(Auth::user()->role == 'siswa')
                <li class="{{ request()->routeIs('sistem_akademik.course.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.course.index') }}" data-title="Course Saya">
                        <i class="bi bi-journal-text"></i>
                        <span class="menu-text">Course Saya</span>
                    </a>
                </li>
                
                <li class="{{ request()->routeIs('sistem_akademik.spp.*') ? 'active' : '' }}">
                    <a href="{{ route('sistem_akademik.spp.index') }}" data-title="SPP Saya">
                        <i class="bi bi-cash-coin"></i>
                        <span class="menu-text">SPP Saya</span>
                    </a>
                </li>
            @endif
            
            <li class="{{ request()->routeIs('sistem_akademik.profile') ? 'active' : '' }}">
                <a href="{{ route('sistem_akademik.profile') }}" data-title="Profil Saya">
                    <i class="bi bi-person-circle"></i>
                    <span class="menu-text">Profil Saya</span>
                </a>
            </li>
        </ul>
    </div>
</div>