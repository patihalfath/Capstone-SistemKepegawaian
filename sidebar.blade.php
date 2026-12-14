<style>
/* =============================================
   SIDEBAR — Batekhan Kemhan RI (Tahap 1)
   Light surface · hairline borders · crimson accent (5%)
   ============================================= */

.main-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh !important;
    width: var(--sidebar-width, 250px) !important;
    z-index: 9999 !important;
    background: var(--bg-surface) !important;
    border-right: 1px solid var(--border-hairline) !important;
    box-shadow: none !important;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Brand */
.sidebar-brand {
    height: var(--topbar-height, 70px) !important;
    padding: 0 18px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    background: var(--bg-surface) !important;
    border-bottom: 1px solid var(--border-hairline) !important;
    margin: 0 !important;
    box-shadow: none !important;
}
.sidebar-brand::after { display: none !important; }

.sidebar-brand a {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
}

.logo-brand {
    width: 34px !important;
    height: 34px !important;
    object-fit: contain !important;
    filter: none;
    flex-shrink: 0;
}

.my-brand-text { margin: 0 !important; line-height: 1.2 !important; }

.text-brand-main {
    display: block;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    letter-spacing: 0.1em;
    color: var(--text-primary) !important;
}

.text-brand-sub {
    display: block;
    margin-top: 2px;
    font-size: 9.5px !important;
    font-weight: 600 !important;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-muted) !important;
}

/* Menu */
.sidebar-menu {
    padding: 12px 10px 24px !important;
    overflow-y: auto;
    list-style: none;
    margin: 0;
}

.sidebar-menu .menu-header {
    padding: 16px 10px 6px !important;
    margin: 0 !important;
    font-size: 10px !important;
    font-weight: 700 !important;
    letter-spacing: 0.1em !important;
    text-transform: uppercase !important;
    color: var(--text-muted) !important;
    background: transparent !important;
}

.sidebar-style-2 .sidebar-menu li a,
.sidebar-menu li a {
    display: flex !important;
    align-items: center !important;
    height: 38px !important;
    padding: 0 12px !important;
    margin-bottom: 2px !important;
    border-radius: var(--radius-md) !important;
    border: 1px solid transparent !important;
    background: transparent !important;
    color: var(--text-secondary) !important;
    font-family: inherit !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    box-shadow: none !important;
    transition: background .15s ease, color .15s ease, border-color .15s ease !important;
    position: static;
    overflow: visible;
}
.sidebar-menu li a::before { display: none !important; }

.sidebar-style-2 .sidebar-menu li a i,
.sidebar-menu li a i {
    width: 18px !important;
    margin-right: 10px !important;
    font-size: 13px !important;
    color: var(--text-muted) !important;
    transition: color .15s ease !important;
    flex-shrink: 0;
    text-align: center;
}

.sidebar-style-2 .sidebar-menu li a:hover,
.sidebar-menu li a:hover {
    background: var(--bg-subtle) !important;
    color: var(--text-primary) !important;
}
.sidebar-style-2 .sidebar-menu li a:hover i,
.sidebar-menu li a:hover i { color: var(--text-secondary) !important; }

/* Active — Cool Slate with Crimson accent */
.sidebar-style-2 .sidebar-menu li.active > a,
.sidebar-menu li.active > a {
    background: var(--bg-subtle) !important;
    border-left: 3px solid var(--kemhan-crimson) !important;
    color: var(--text-primary) !important;
    padding-left: 12px !important;
    font-weight: 600 !important;
    box-shadow: none !important;
}
.sidebar-style-2 .sidebar-menu li.active > a i,
.sidebar-menu li.active > a i { color: var(--kemhan-crimson) !important; }

/* Sub-menu */
.sidebar-menu .dropdown-menu,
.main-sidebar .sidebar-menu li ul.dropdown-menu {
    position: static !important;
    float: none !important;
    display: none !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 2px 0 4px 38px !important;
    margin: 0 !important;
    min-width: 0 !important;
}
.main-sidebar .sidebar-menu li.active > ul.dropdown-menu,
.main-sidebar .sidebar-menu li.open > ul.dropdown-menu {
    display: block !important;
}

.sidebar-menu .dropdown-menu li a,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a {
    height: 34px !important;
    padding: 0 10px !important;
    margin-bottom: 1px !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    color: #475569 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    border-radius: var(--radius-sm) !important;
}
.sidebar-menu .dropdown-menu li a i,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a i {
    font-size: 10px !important;
    margin-right: 8px !important;
    color: var(--text-muted) !important;
}
.sidebar-menu .dropdown-menu li a:hover,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a:hover {
    background: var(--bg-subtle) !important;
    color: #0F172A !important;
}
.sidebar-menu .dropdown-menu li.active > a {
    background: transparent !important;
    border-color: transparent !important;
    color: #8B151B !important;
    font-weight: 600 !important;
    padding-left: 10px !important;
}

/* Mini mode */
body.sidebar-mini .main-sidebar { width: var(--sidebar-mini-width, 65px) !important; }
body.sidebar-mini .main-sidebar .sidebar-brand { padding: 0 10px !important; justify-content: center !important; }
body.sidebar-mini .main-sidebar .sidebar-brand .my-brand-text { display: none !important; }
body.sidebar-mini .main-sidebar .logo-brand { width: 30px !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li > a span,
body.sidebar-mini .main-sidebar .sidebar-menu li.menu-header { display: none !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li > a { justify-content: center !important; padding: 0 !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li > a i { margin-right: 0 !important; }

body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu { display: none !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li.open > ul.dropdown-menu {
    display: block !important;
    position: absolute !important;
    left: calc(var(--sidebar-mini-width, 65px) + 8px) !important;
    top: auto !important;
    min-width: 190px !important;
    padding: 8px !important;
    background: var(--bg-surface) !important;
    border: 1px solid var(--border-hairline) !important;
    border-radius: var(--radius-md) !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .1) !important;
    z-index: 10000;
}
body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu li a {
    height: 34px !important;
    padding: 0 10px !important;
    color: var(--text-secondary) !important;
    justify-content: flex-start !important;
}
body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu li a:hover {
    background: var(--bg-subtle) !important;
    color: var(--text-primary) !important;
}
</style>
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">

        {{-- Brand Logo --}}
        <div class="sidebar-brand">
            <a href="/">
                <img src="{{ asset('assets/img/logo.png') }}"
                     alt="Logo Kemhan"
                     class="logo-brand"
                     onerror="this.src='https://awsimages.detik.net.id/community/media/visual/2022/01/21/logo-baru-kemhan-dok-istimewa_11.png?w=700'">
                <div class="my-brand-text">
                    <span class="text-brand-main">BATEKHAN</span>
                    <span class="text-brand-sub">Kemhan RI</span>
                </div>
            </a>
        </div>

        {{-- Navigation Menu --}}
        <ul class="sidebar-menu">
            @if (Auth::check())

                {{-- ADMIN & MANAGER --}}
                @if (Auth::user()->type === 'admin' || Auth::user()->type === 'manager')

                    <li class="menu-header">Main Menu</li>

                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-header">Master Data</li>

                    <li class="nav-item dropdown {{ Request::routeIs('pegawai', 'jabatan', 'pegawai.*', 'jabatan.*') ? 'active' : '' }}">
                        <a href="#" class="nav-link has-dropdown">
                            <i class="fas fa-users"></i>
                            <span>Data Pegawai</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="{{ request()->routeIs('pegawai') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('pegawai') }}">
                                    <i class="fas fa-list-ul"></i> <span>List Pegawai</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('jabatan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('jabatan') }}">
                                    <i class="fas fa-id-badge"></i> <span>List Jabatan</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-header">Absensi</li>

                    <li class="nav-item {{ request()->routeIs('rekapdata.index') ? 'active' : '' }}">
                        <a href="{{ route('rekapdata.index') }}" class="nav-link">
                            <i class="fas fa-calendar-check"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->routeIs('admin.analitik*') ? 'active' : '' }}">
                        <a href="{{ route('admin.analitik') }}" class="nav-link">
                            <i class="fas fa-chart-line"></i>
                            <span>Analitik Kehadiran</span>
                        </a>
                    </li>

                    <li class="menu-header">Pengaturan</li>

                    <li class="nav-item {{ request()->routeIs('admin.jamkerja.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.jamkerja.index') }}" class="nav-link">
                            <i class="fas fa-clock"></i>
                            <span>Jadwal Kerja</span>
                        </a>
                    </li>

                {{-- USER / PEGAWAI --}}
                @elseif(Auth::user()->type === 'user')

                    <li class="menu-header">Personal</li>

                    <li class="nav-item {{ request()->routeIs('home.pegawai') ? 'active' : '' }}">
                        <a href="{{ route('home.pegawai') }}" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-header">Presensi</li>

                    <li class="nav-item {{ request()->routeIs('absen.detail') ? 'active' : '' }}">
                        <a href="{{ route('absen.detail') }}" class="nav-link">
                            <i class="fas fa-history"></i>
                            <span>Riwayat Absen</span>
                        </a>
                    </li>

                @endif

                {{-- Profile (semua role) --}}
                <li class="menu-header">Akun</li>

                <li class="nav-item {{ request()->routeIs('profile.index', 'profile.edit') ? 'active' : '' }}">
                    <a href="{{ route('profile.index') }}" class="nav-link">
                        <i class="fas fa-user-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>

            @endif
        </ul>
    </aside>
</div>
