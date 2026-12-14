<style>
/* =============================================
   TOPBAR — Batekhan Kemhan RI (Tahap 1)
   Clean white surface · hairline border · 5% accent strip
   ============================================= */

.navbar-bg {
    position: fixed !important;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 880;
    height: var(--topbar-height, 70px);
    background: var(--bg-surface) !important;
    border-bottom: 1px solid var(--border-hairline) !important;
    box-shadow: none !important;
}

.main-navbar {
    position: fixed !important;
    top: 0;
    width: calc(100% - var(--sidebar-width, 250px)) !important;
    left: var(--sidebar-width, 250px) !important;
    z-index: 890;
    transition: left .25s ease, width .25s ease;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    display: flex !important;
    align-items: center !important;
    height: var(--topbar-height, 70px) !important;
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
    padding: 0 24px !important;
}

/* 2.5px Kemhan crimson hairline */
.main-navbar::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 2.5px;
    background: #8B151B;
    z-index: 10001;
}

body.sidebar-mini .main-navbar {
    width: calc(100% - var(--sidebar-mini-width, 65px)) !important;
    left: var(--sidebar-mini-width, 65px) !important;
}

@media (max-width: 991px) {
    .main-navbar {
        width: 100% !important;
        left: 0 !important;
        padding: 0 16px !important;
    }
    .search-element { display: none !important; }
}

/* Hamburger */
.main-navbar .nav-link-lg {
    color: var(--text-secondary) !important;
    font-size: 16px !important;
    width: 36px;
    height: 36px;
    padding: 0 !important;
    border-radius: var(--radius-md) !important;
    border: 1px solid var(--border-hairline);
    background: var(--bg-surface);
    transition: background .15s ease, color .15s ease, border-color .15s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}
.main-navbar .nav-link-lg:hover {
    background: var(--bg-subtle) !important;
    border-color: var(--border-strong);
    color: var(--text-primary) !important;
}

/* Page Title in Topbar */
.navbar-title-area {
    display: flex;
    flex-direction: column;
    margin-left: 14px;
}
.navbar-page-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.2;
}
.navbar-page-sub {
    font-size: 11px;
    font-weight: 500;
    color: var(--text-muted);
    margin-top: 2px;
}

/* Right Side */
.navbar-right {
    display: flex !important;
    align-items: center !important;
    height: 100% !important;
    gap: 10px;
    margin-left: auto;
}

.topbar-role-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.02em;
    background: #FEFCE8;
    border: 1px solid #E5D5B5;
    color: #855D18;
}
.topbar-role-pill--admin {
    background: #FAF8F5;
    border-color: #E5D5B5;
    color: #855D18;
}
.topbar-role-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

/* User Dropdown Trigger */
.nav-link-user {
    display: flex !important;
    align-items: center !important;
    padding: 5px 10px 5px 6px !important;
    border-radius: var(--radius-md) !important;
    border: 1px solid var(--border-hairline);
    background: var(--bg-surface);
    cursor: pointer !important;
    transition: background .15s ease, border-color .15s ease !important;
    color: var(--text-primary) !important;
    text-decoration: none !important;
    gap: 10px;
}
.nav-link-user:hover {
    background: var(--bg-subtle) !important;
    border-color: var(--border-strong);
    color: var(--text-primary) !important;
}

.nav-link-user img {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    border: 1.5px solid var(--border-strong) !important;
    box-shadow: none !important;
    flex-shrink: 0;
}

.user-info-block {
    display: flex;
    flex-direction: column;
    text-align: left;
}
.user-name-text {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--text-primary) !important;
    line-height: 1.15 !important;
    white-space: nowrap;
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.user-role-text {
    font-size: 10.5px !important;
    font-weight: 500 !important;
    color: var(--text-muted) !important;
    text-transform: capitalize;
    margin-top: 2px;
}
.user-chevron {
    font-size: 10px;
    color: var(--text-muted);
    margin-left: 2px;
}

/* Dropdown Menu */
.navbar-right .dropdown-menu {
    border: 1px solid var(--border-hairline) !important;
    border-radius: var(--radius-lg) !important;
    box-shadow: 0 10px 28px rgba(15, 23, 42, .1) !important;
    padding: 8px !important;
    min-width: 220px !important;
    margin-top: 8px !important;
    background: var(--bg-surface) !important;
}

.navbar-gold-bar { display: none; }

/* Topbar gold accent line below logo/brand crest */
.navbar-brand::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 16px;
    right: 16px;
    height: 2.5px;
    background: #B48327;
}

/* Main Content Offset */
.main-content {
    padding-top: 90px !important;
    padding-left: 274px !important;
    padding-right: 24px !important;
    background-color: var(--bg-canvas) !important;
}
body.sidebar-mini .main-content {
    padding-left: 89px !important;
}
@media (max-width: 991px) {
    .main-content {
        padding-left: 16px !important;
        padding-right: 16px !important;
        padding-top: 90px !important;
    }
}
</style>

<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar">

    {{-- Left: Hamburger + Page Title --}}
    <div class="d-flex align-items-center">
        <ul class="navbar-nav mr-2">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
        <div class="navbar-title-area d-none d-md-flex">
            <span class="navbar-page-title">@yield('konten-title', 'Batekhan Kemhan RI')</span>
            <span class="navbar-page-sub">Kementerian Pertahanan Republik Indonesia</span>
        </div>
    </div>

    {{-- Right: Role Pill & User Dropdown --}}
    <ul class="navbar-nav navbar-right">
        @auth
            @php
                $user     = Auth::user();
                $pegawai  = \App\Models\Pegawai::withoutGlobalScope('non_admin')->where('user_id', $user->id)->first();
                $displayName = $pegawai && $pegawai->nama_pegawai ? $pegawai->nama_pegawai : $user->name;
                $photoUrl = ($pegawai && $pegawai->foto && file_exists(public_path('uploads/pegawai/' . $pegawai->foto)))
                    ? asset('uploads/pegawai/' . $pegawai->foto)
                    : asset('assets/img/avatar/avatar-1.png');
                $isAdminRole = in_array($user->type, ['admin', 'manager']);
            @endphp

            <li class="d-none d-md-flex align-items-center">
                <span class="topbar-role-pill {{ $isAdminRole ? 'topbar-role-pill--admin' : '' }}">
                    <span class="topbar-role-dot"></span>
                    {{ ucfirst($user->type) }}
                </span>
            </li>

            <li class="dropdown">
                <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-user">
                    <img alt="Foto Profil" src="{{ $photoUrl }}" class="rounded-circle"
                         onerror="this.src='{{ asset('assets/img/avatar/avatar-1.png') }}'">
                    <div class="user-info-block d-none d-sm-flex">
                        <span class="user-name-text">{{ $displayName }}</span>
                        <span class="user-role-text">{{ ucfirst($user->type) }}</span>
                    </div>
                    <i class="fas fa-chevron-down user-chevron d-none d-sm-inline"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-title">
                        <div style="display:flex; align-items:center; gap:10px; text-transform:none; letter-spacing:0;">
                            <img src="{{ $photoUrl }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:1.5px solid var(--border-strong);"
                                 onerror="this.src='{{ asset('assets/img/avatar/avatar-1.png') }}'">
                            <div style="min-width:0;">
                                <div style="font-size:13px;font-weight:700;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $displayName }}</div>
                                <div style="font-size:11px;color:var(--text-muted);font-weight:500;text-transform:capitalize;">{{ $user->type }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>

                    <a href="{{ route('profile.index') }}" class="dropdown-item">
                        <i class="far fa-user" style="color:var(--text-muted);width:16px;"></i>
                        Profil Saya
                    </a>

                    <div class="dropdown-divider"></div>

                    <a href="#" class="dropdown-item text-danger"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt" style="width:16px;color:var(--kemhan-crimson);"></i>
                        Keluar
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </li>
        @endauth
    </ul>

    <div class="navbar-gold-bar"></div>
</nav>