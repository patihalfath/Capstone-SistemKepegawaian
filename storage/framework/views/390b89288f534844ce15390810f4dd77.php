<style>
/* =============================================
   TOPBAR — Batekhan Kemhan RI
   ============================================= */

.navbar-bg {
    position: fixed !important;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 880;
    height: 70px;
    background: linear-gradient(90deg, #810202 0%, #9b0303 50%, #810202 100%) !important;
    border: none !important;
    box-shadow: 0 2px 20px rgba(129, 2, 2, 0.4) !important;
}

.main-navbar {
    position: fixed !important;
    top: 0;
    width: calc(100% - 250px) !important;
    left: 250px !important;
    z-index: 890;
    transition: all 0.3s ease;
    font-family: 'Inter', sans-serif;
    display: flex !important;
    align-items: center !important;
    height: 70px !important;
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
    padding: 0 24px !important;
}

body.sidebar-mini .main-navbar {
    width: calc(100% - 65px) !important;
    left: 65px !important;
}

@media (max-width: 991px) {
    .main-navbar {
        width: 100% !important;
        left: 0 !important;
        padding: 0 16px !important;
    }
    .main-content { padding-left: 15px !important; padding-right: 15px !important; }
    .search-element { display: none !important; }
}

/* ── Hamburger Icon ── */
.main-navbar .nav-link-lg {
    color: rgba(255,255,255,0.85) !important;
    font-size: 18px !important;
    padding: 8px !important;
    border-radius: 8px !important;
    transition: all 0.2s ease !important;
    display: flex !important;
    align-items: center !important;
}
.main-navbar .nav-link-lg:hover {
    background: rgba(255,255,255,0.12) !important;
    color: #fff !important;
}

/* ── Page Title in Topbar ── */
.navbar-title-area {
    display: flex;
    flex-direction: column;
    margin-left: 12px;
}
.navbar-page-title {
    font-size: 14px;
    font-weight: 700;
    color: #fff;
    line-height: 1;
}
.navbar-page-sub {
    font-size: 11px;
    color: rgba(255,255,255,0.65);
    margin-top: 2px;
}

/* ── Right Side Navbar ── */
.navbar-right {
    display: flex !important;
    align-items: center !important;
    height: 100% !important;
    gap: 4px;
    margin-left: auto;
}

/* ── User Dropdown Trigger ── */
.nav-link-user {
    display: flex !important;
    align-items: center !important;
    padding: 6px 10px !important;
    border-radius: 10px !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    color: #fff !important;
    text-decoration: none !important;
    gap: 10px;
}
.nav-link-user:hover {
    background: rgba(255,255,255,0.12) !important;
    color: #fff !important;
}

.nav-link-user img {
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    border: 2px solid rgba(201, 168, 76, 0.7) !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
    flex-shrink: 0;
}

.user-info-block {
    display: flex;
    flex-direction: column;
    text-align: left;
}
.user-name-text {
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff !important;
    line-height: 1 !important;
    white-space: nowrap;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.user-role-text {
    font-size: 10px !important;
    font-weight: 500 !important;
    color: rgba(201, 168, 76, 0.9) !important;
    letter-spacing: 0.5px;
    text-transform: capitalize;
    margin-top: 2px;
}
.user-chevron {
    font-size: 10px;
    color: rgba(255,255,255,0.6);
    margin-left: 4px;
}

/* ── User Dropdown Menu ── */
.navbar-right .dropdown-menu {
    border: none !important;
    border-radius: 16px !important;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15) !important;
    padding: 8px !important;
    min-width: 200px !important;
    margin-top: 6px !important;
    background: #fff !important;
}

/* ── Topbar Gold Divider ── */
.navbar-gold-bar {
    position: absolute;
    bottom: 0;
    left: 250px;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, rgba(201,168,76,0.4), rgba(201,168,76,0.8), rgba(201,168,76,0.4));
}
body.sidebar-mini .navbar-gold-bar { left: 65px; }
@media (max-width: 991px) { .navbar-gold-bar { left: 0; } }

/* ── Main Content Offset ── */
.main-content {
    padding-top: 90px !important;
    padding-left: 270px !important;
    padding-right: 20px !important;
    background-color: #F8F7F4 !important;
}
body.sidebar-mini .main-content {
    padding-left: 85px !important;
}
@media (max-width: 991px) {
    .main-content {
        padding-left: 15px !important;
        padding-right: 15px !important;
        padding-top: 90px !important;
    }
}
</style>

<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar">

    
    <div class="d-flex align-items-center">
        <ul class="navbar-nav mr-2">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
        <div class="navbar-title-area d-none d-md-flex">
            <span class="navbar-page-title">Batekhan Kemhan RI</span>
            <span class="navbar-page-sub">Sistem Manajemen Absensi</span>
        </div>
    </div>

    
    <ul class="navbar-nav navbar-right">
        <?php if(auth()->guard()->check()): ?>
            <?php
                $user     = Auth::user();
                $pegawai  = \App\Models\Pegawai::withoutGlobalScope('non_admin')->where('user_id', $user->id)->first();
                $displayName = $pegawai && $pegawai->nama_pegawai ? $pegawai->nama_pegawai : $user->name;
                $photoUrl = ($pegawai && $pegawai->foto && file_exists(public_path('uploads/pegawai/' . $pegawai->foto)))
                    ? asset('uploads/pegawai/' . $pegawai->foto)
                    : asset('assets/img/avatar/avatar-1.png');
            ?>

            <li class="dropdown">
                <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                    <img alt="Foto Profil" src="<?php echo e($photoUrl); ?>" class="rounded-circle"
                         onerror="this.src='<?php echo e(asset('assets/img/avatar/avatar-1.png')); ?>'">
                    <div class="user-info-block d-none d-sm-flex">
                        <span class="user-name-text"><?php echo e($displayName); ?></span>
                        <span class="user-role-text"><?php echo e(ucfirst($user->type)); ?></span>
                    </div>
                    <i class="fas fa-chevron-down user-chevron d-none d-sm-inline"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-title">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <img src="<?php echo e($photoUrl); ?>" alt="" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid #C9A84C;"
                                 onerror="this.src='<?php echo e(asset('assets/img/avatar/avatar-1.png')); ?>'">
                            <div>
                                <div style="font-size:13px;font-weight:700;color:#1a1a2e;"><?php echo e($displayName); ?></div>
                                <div style="font-size:10px;color:#C9A84C;font-weight:600;text-transform:capitalize;"><?php echo e($user->type); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>

                    <a href="<?php echo e(route('profile.index')); ?>" class="dropdown-item">
                        <i class="far fa-user" style="color:#810202;width:16px;"></i>
                        Profil Saya
                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="#" class="dropdown-item text-danger"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt" style="width:16px;color:#810202;"></i>
                        Keluar
                    </a>
                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;">
                        <?php echo csrf_field(); ?>
                    </form>
                </div>
            </li>
        <?php endif; ?>
    </ul>

    
    <div class="navbar-gold-bar"></div>
</nav>
<?php /**PATH C:\Laragon\www\kemhan_share\resources\views/layout/_partials/topbar.blade.php ENDPATH**/ ?>