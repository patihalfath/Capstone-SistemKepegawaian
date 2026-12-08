<style>
/* =============================================
   SIDEBAR — Batekhan Kemhan RI
   Theme: Maroon Dark Gradient + Gold Accents
   ============================================= */

/* ── Sidebar Container ── */
.main-sidebar,
body.sidebar-mini .main-sidebar:after {
    background: linear-gradient(180deg, #3a0000 0%, #5a0000 40%, #810202 100%) !important;
}
.main-sidebar {
    position: fixed !important;
    height: 100vh !important;
    z-index: 9999 !important;
    box-shadow: 4px 0 24px rgba(0,0,0,0.25) !important;
    border-right: none !important;
    width: 250px;
}

/* ── Brand Logo Area ── */
.sidebar-brand {
    height: 72px !important;
    padding: 0 20px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: rgba(0,0,0,0.25) !important;
    border-bottom: 1px solid rgba(201,168,76,0.3) !important;
    margin-bottom: 8px !important;
    box-shadow: none !important;
    position: relative;
}

.sidebar-brand::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 20px;
    right: 20px;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.6), transparent);
}

.sidebar-brand a {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
}

.logo-brand {
    width: 42px !important;
    height: 42px !important;
    object-fit: contain !important;
    filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
    flex-shrink: 0;
}

.my-brand-text {
    margin: 0 !important;
    line-height: 1.2 !important;
}

.text-brand-main {
    font-size: 15px !important;
    font-weight: 800 !important;
    color: #fff !important;
    display: block;
    letter-spacing: 1px;
    font-family: 'Inter', sans-serif;
}

.text-brand-sub {
    font-size: 9px !important;
    font-weight: 500 !important;
    color: rgba(201, 168, 76, 0.9) !important;
    display: block;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-top: 1px;
}

/* ── Menu Container ── */
.sidebar-menu {
    padding: 8px 12px 20px !important;
    overflow-y: auto;
}

/* ── Menu Header (Sections) ── */
.sidebar-menu .menu-header {
    padding: 16px 10px 6px !important;
    font-size: 9.5px !important;
    font-weight: 700 !important;
    letter-spacing: 1.8px !important;
    color: rgba(201, 168, 76, 0.7) !important;
    text-transform: uppercase !important;
    margin-top: 4px !important;
    font-family: 'Inter', sans-serif !important;
}

/* ── Menu Items ── */
.sidebar-style-2 .sidebar-menu li a,
.sidebar-menu li a {
    border-radius: 10px !important;
    margin-bottom: 3px !important;
    color: rgba(255,255,255,0.65) !important;
    font-weight: 500 !important;
    font-size: 13.5px !important;
    display: flex !important;
    align-items: center !important;
    transition: all 0.2s ease !important;
    padding: 0 14px !important;
    height: 42px !important;
    text-decoration: none !important;
    outline: none !important;
    box-shadow: none !important;
    border: none !important;
    font-family: 'Inter', sans-serif !important;
    position: relative;
    overflow: hidden;
    background: transparent !important;
    background-color: transparent !important;
}

.sidebar-style-2 .sidebar-menu li a::before,
.sidebar-menu li a::before {
    display: none !important;
}

/* ── Menu Icon ── */
.sidebar-style-2 .sidebar-menu li a i,
.sidebar-menu li a i {
    width: 20px !important;
    font-size: 14px !important;
    margin-right: 11px !important;
    color: rgba(255,255,255,0.5) !important;
    transition: all 0.2s ease !important;
    flex-shrink: 0;
}

/* ── Hover State ── */
.sidebar-style-2 .sidebar-menu li a:hover,
.sidebar-menu li a:hover {
    background: rgba(255,255,255,0.08) !important;
    background-color: transparent !important;
    color: rgba(255,255,255,0.95) !important;
}
.sidebar-style-2 .sidebar-menu li a:hover i,
.sidebar-menu li a:hover i {
    color: var(--gold, #C9A84C) !important;
}

/* ── Active State ── */
.sidebar-style-2 .sidebar-menu li.active > a,
.sidebar-menu li.active > a {
    background: rgba(201, 168, 76, 0.15) !important;
    background-color: transparent !important;
    color: #fff !important;
    border-left: 3px solid #C9A84C !important;
    padding-left: 11px !important;
}
.sidebar-style-2 .sidebar-menu li.active > a i,
.sidebar-menu li.active > a i {
    color: #C9A84C !important;
}

/* ── Dropdown Sub-menu Container ── */
.sidebar-menu .dropdown-menu,
.main-sidebar .sidebar-menu li.active ul.dropdown-menu,
.main-sidebar .sidebar-menu li.active > ul.dropdown-menu {
    background: transparent !important;
    background-color: transparent !important;
    padding: 2px 0 4px 12px !important;
    margin-top: 0 !important;
    border: none !important;
    box-shadow: none !important;
}

/* ── Dropdown Sub-menu Items ── */
.sidebar-menu .dropdown-menu li a,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a {
    font-size: 12.5px !important;
    height: 36px !important;
    padding: 0 12px !important;
    color: rgba(255,255,255,0.55) !important;
    background: transparent !important;
    background-color: transparent !important;
    border-radius: 8px !important;
    margin-bottom: 1px !important;
    border-left: none !important;
}
.sidebar-menu .dropdown-menu li a:hover,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a:hover,
.main-sidebar .sidebar-menu li.active > ul.dropdown-menu li a:hover {
    color: rgba(255,255,255,0.9) !important;
    background: rgba(255,255,255,0.07) !important;
    background-color: transparent !important;
}
.sidebar-menu .dropdown-menu li.active > a {
    color: #C9A84C !important;
    background: rgba(201,168,76,0.1) !important;
    border-left: 2px solid #C9A84C !important;
    padding-left: 10px !important;
}
.sidebar-menu .dropdown-menu li a i,
.main-sidebar .sidebar-menu li ul.dropdown-menu li a i {
    font-size: 11px !important;
    margin-right: 8px !important;
    color: rgba(255,255,255,0.45) !important;
}

/* ── Sidebar Mini Mode ── */
body.sidebar-mini .main-sidebar .sidebar-brand .my-brand-text { display: none !important; }
body.sidebar-mini .main-sidebar .sidebar-brand { padding: 0 10px !important; justify-content: center !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li > a span,
body.sidebar-mini .main-sidebar .sidebar-menu li.menu-header { display: none !important; }
body.sidebar-mini .main-sidebar .sidebar-menu > li > a i { margin-right: 0 !important; }
body.sidebar-mini .main-sidebar { width: 65px !important; }
body.sidebar-mini .main-sidebar .logo-brand { width: 34px !important; }

/* Mini mode dropdown: override Stisla's background-color:#fff */
body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu {
    background: linear-gradient(180deg, #4a0000 0%, #810202 100%) !important;
    background-color: transparent !important;
    border-radius: 12px !important;
    border: 1px solid rgba(201,168,76,0.2) !important;
    box-shadow: 4px 4px 20px rgba(0,0,0,0.3) !important;
    left: 65px !important;
    padding: 8px !important;
}
body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu li a {
    background: transparent !important;
    background-color: transparent !important;
    color: rgba(255,255,255,0.7) !important;
    height: 38px !important;
    padding: 0 14px !important;
    border-radius: 8px !important;
}
body.sidebar-mini .main-sidebar .sidebar-menu > li ul.dropdown-menu li a:hover {
    background: rgba(255,255,255,0.1) !important;
    color: #fff !important;
}
body.sidebar-mini .main-sidebar .sidebar-menu > li.active > a {
    background: rgba(201,168,76,0.2) !important;
    background-color: transparent !important;
    box-shadow: 0 4px 12px rgba(201,168,76,0.2) !important;
    color: #fff !important;
}
</style>

<div class="main-sidebar sidebar-style-2" style="font-family:'Inter',sans-serif;">
    <aside id="sidebar-wrapper">

        
        <div class="sidebar-brand">
            <a href="/">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>"
                     alt="Logo Kemhan"
                     class="logo-brand"
                     onerror="this.src='https://awsimages.detik.net.id/community/media/visual/2022/01/21/logo-baru-kemhan-dok-istimewa_11.png?w=700'">
                <div class="my-brand-text">
                    <span class="text-brand-main">BATEKHAN</span>
                    <span class="text-brand-sub">Kemhan RI</span>
                </div>
            </a>
        </div>

        
        <ul class="sidebar-menu">
            <?php if(Auth::check()): ?>

                
                <?php if(Auth::user()->type === 'admin' || Auth::user()->type === 'manager'): ?>

                    <li class="menu-header">Main Menu</li>

                    <li class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-header">Master Data</li>

                    <li class="nav-item dropdown <?php echo e(Request::routeIs('pegawai', 'jabatan', 'pegawai.*', 'jabatan.*') ? 'active' : ''); ?>">
                        <a href="#" class="nav-link has-dropdown">
                            <i class="fas fa-users"></i>
                            <span>Data Pegawai</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="<?php echo e(request()->routeIs('pegawai') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('pegawai')); ?>">
                                    <i class="fas fa-list-ul"></i> <span>List Pegawai</span>
                                </a>
                            </li>
                            <li class="<?php echo e(request()->routeIs('jabatan') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('jabatan')); ?>">
                                    <i class="fas fa-id-badge"></i> <span>List Jabatan</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-header">Absensi</li>

                    <li class="nav-item <?php echo e(request()->routeIs('rekapdata.index') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('rekapdata.index')); ?>" class="nav-link">
                            <i class="fas fa-calendar-check"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </li>

                    <li class="nav-item <?php echo e(request()->routeIs('admin.analitik*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('admin.analitik')); ?>" class="nav-link">
                            <i class="fas fa-chart-line"></i>
                            <span>Analitik Kehadiran</span>
                        </a>
                    </li>

                    <li class="menu-header">Pengaturan</li>

                    <li class="nav-item <?php echo e(request()->routeIs('admin.jamkerja.index') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('admin.jamkerja.index')); ?>" class="nav-link">
                            <i class="fas fa-clock"></i>
                            <span>Jadwal Kerja</span>
                        </a>
                    </li>

                
                <?php elseif(Auth::user()->type === 'user'): ?>

                    <li class="menu-header">Personal</li>

                    <li class="nav-item <?php echo e(request()->routeIs('home.pegawai') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('home.pegawai')); ?>" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-header">Presensi</li>

                    <li class="nav-item <?php echo e(request()->routeIs('absen.detail') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('absen.detail')); ?>" class="nav-link">
                            <i class="fas fa-history"></i>
                            <span>Riwayat Absen</span>
                        </a>
                    </li>

                <?php endif; ?>

                
                <li class="menu-header">Akun</li>

                <li class="nav-item <?php echo e(request()->routeIs('profile.index', 'profile.edit') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('profile.index')); ?>" class="nav-link">
                        <i class="fas fa-user-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>

            <?php endif; ?>
        </ul>
    </aside>
</div><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/layout/_partials/sidebar.blade.php ENDPATH**/ ?>