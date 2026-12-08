<?php $__env->startSection('konten-title', 'Login — Batekhan Kemhan RI'); ?>

<?php $__env->startSection('auth'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        overflow: hidden;
    }

    /* ── Background ── */
    .login-bg {
        position: fixed;
        inset: 0;
        background:
            linear-gradient(135deg,
                rgba(58, 0, 0, 0.97) 0%,
                rgba(90, 0, 0, 0.95) 40%,
                rgba(129, 2, 2, 0.90) 70%,
                rgba(90, 0, 0, 0.96) 100%);
        z-index: 0;
    }

    /* Geometric pattern overlay */
    .login-bg::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 80%, rgba(201,168,76,0.08) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(201,168,76,0.06) 0%, transparent 50%),
            radial-gradient(circle at 50% 50%, rgba(255,255,255,0.02) 0%, transparent 60%);
    }

    /* Decorative lines */
    .login-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(45deg, transparent 40%, rgba(201,168,76,0.03) 50%, transparent 60%),
            linear-gradient(-45deg, transparent 40%, rgba(255,255,255,0.02) 50%, transparent 60%);
        background-size: 60px 60px;
    }

    /* ── Layout ── */
    .login-wrapper {
        position: relative;
        z-index: 1;
    }

    /* ── Left Panel (branding) ── */
    /* position:fixed = SEPENUHNYA terisolasi dari panel kanan, tidak akan pernah bergeser */
    .login-left {
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 60px;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        /* Lebar default: full (sebelum breakpoint desktop) */
        width: 100%;
    }

    @media (min-width: 1024px) {
        .login-left {
            display: flex;
            width: calc(100% - 460px);
        }
        .login-right {
            width: 460px;
        }
    }

    .login-left-logo {
        width: 100px;
        height: auto;
        filter: drop-shadow(0 8px 24px rgba(0,0,0,0.4));
        margin-bottom: 32px;
    }

    .login-left-title {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fff;
        text-align: center;
        line-height: 1.1;
        letter-spacing: -0.5px;
        margin-bottom: 16px;
    }

    .login-left-title span {
        color: #C9A84C;
    }

    .login-left-sub {
        font-size: 14px;
        color: rgba(255,255,255,0.6);
        text-align: center;
        line-height: 1.6;
        max-width: 320px;
    }

    .login-left-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(201,168,76,0.15);
        border: 1px solid rgba(201,168,76,0.3);
        border-radius: 100px;
        padding: 8px 20px;
        margin-top: 40px;
        color: #C9A84C;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* ── Right Panel (form) ── */
    /* position:fixed ke kanan, overflow-y:auto = card bisa panjang, scroll di dalam panel */
    .login-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding: 40px 32px;
        background: rgba(255,255,255,0.04);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-left: 1px solid rgba(255,255,255,0.08);
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        overflow-y: auto;
        width: 100%;
        /* Vertikal centering via padding saat konten pendek */
        padding-top: max(40px, calc((100vh - 580px) / 2));
        padding-bottom: 40px;
    }

    @media (min-width: 1024px) {
        .login-right { width: 460px; }
    }

    /* ── Form Card ── */
    .login-card {
        background: #fff;
        border-radius: 24px;
        padding: 40px 36px;
        width: 100%;
        max-width: 400px;
        box-shadow:
            0 20px 60px rgba(0,0,0,0.3),
            0 0 0 1px rgba(255,255,255,0.08);
    }

    /* Form body flex column */
    .login-card form {
        display: flex;
        flex-direction: column;
    }

    /* ── Logo (mobile) ── */
    .login-logo-mobile {
        text-align: center;
        margin-bottom: 28px;
    }
    .login-logo-mobile img {
        width: 68px;
        height: auto;
        filter: drop-shadow(0 4px 12px rgba(129,2,2,0.3));
    }
    .login-logo-mobile h1 {
        font-size: 1.5rem;
        font-weight: 900;
        color: #1a1a2e;
        margin-top: 12px;
        letter-spacing: -0.3px;
    }
    .login-logo-mobile p {
        font-size: 13px;
        color: #6B7280;
        margin-top: 4px;
    }

    /* ── Gold Divider ── */
    .login-divider {
        height: 3px;
        background: linear-gradient(90deg, transparent, #C9A84C, transparent);
        border-radius: 2px;
        margin-bottom: 28px;
    }

    /* ── Tab Switch ── */
    .login-tabs {
        display: flex;
        background: #F3F4F6;
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 28px;
        gap: 4px;
    }
    .login-tab-btn {
        flex: 1;
        padding: 9px 12px;
        border: none;
        border-radius: 9px;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #6B7280;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }
    .login-tab-btn.active {
        background: #810202;
        color: #fff;
        box-shadow: 0 4px 12px rgba(129,2,2,0.3);
    }

    /* ── Input Fields ── */
    .input-group-kemhan {
        position: relative;
        margin-bottom: 18px;
    }
    .input-group-kemhan label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .input-group-kemhan .input-wrap {
        position: relative;
    }
    .input-group-kemhan input {
        width: 100%;
        padding: 12px 14px 12px 44px;
        border: 1.5px solid #E5E7EB;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #1a1a2e;
        background: #F9FAFB;
        outline: none;
        transition: all 0.2s ease;
    }
    .input-group-kemhan input:focus {
        border-color: #810202;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(129,2,2,0.10);
    }
    .input-group-kemhan .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
        font-size: 14px;
        pointer-events: none;
        transition: color 0.2s;
    }
    .input-group-kemhan input:focus ~ .input-icon,
    .input-group-kemhan .input-wrap:focus-within .input-icon {
        color: #810202;
    }

    /* ── Forgot Password ── */
    .forgot-link {
        display: block;
        text-align: right;
        font-size: 12px;
        font-weight: 600;
        color: #810202;
        text-decoration: none;
        margin-top: -8px;
        margin-bottom: 20px;
        transition: color 0.2s;
    }
    .forgot-link:hover { color: #5a0000; }

    /* ── Submit Button ── */
    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #9b0303, #5a0000);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.3px;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 6px 20px rgba(129,2,2,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-login:hover {
        background: linear-gradient(135deg, #b50404, #810202);
        box-shadow: 0 8px 24px rgba(129,2,2,0.5);
        transform: translateY(-1px);
    }
    .btn-login:active { transform: translateY(0); }
    .btn-login:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

    /* ── Divider OR ── */
    .or-divider {
        display: flex;
        align-items: center;
        margin: 20px 0;
        gap: 12px;
    }
    .or-divider::before, .or-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #E5E7EB;
    }
    .or-divider span {
        font-size: 11px;
        font-weight: 700;
        color: #9CA3AF;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ── Register Link ── */
    .register-link {
        text-align: center;
        margin-top: 20px;
        font-size: 13px;
        color: #6B7280;
    }
    .register-link a {
        color: #810202;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 1px solid rgba(129,2,2,0.3);
        transition: all 0.2s;
    }
    .register-link a:hover { border-color: #810202; }

    /* ── Error message ── */
    .error-box {
        background: #fff0f0;
        border: 1px solid rgba(129,2,2,0.2);
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 16px;
        font-size: 13px;
        color: #810202;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ── Spin animation ── */
    @keyframes spin { to { transform: rotate(360deg); } }
    .fa-spin-custom { animation: spin 1s linear infinite; }
</style>


<div class="login-bg"></div>

<div class="login-wrapper">

    
    <div class="login-left">
        <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="Logo Kemhan" class="login-left-logo"
             onerror="this.src='https://awsimages.detik.net.id/community/media/visual/2022/01/21/logo-baru-kemhan-dok-istimewa_11.png?w=700'">
        <div class="login-left-title">
            SISTEM<br>KEPEGAWAIAN<br><span>BATEKHAN</span>
        </div>
        <p class="login-left-sub">
            Platform terintegrasi untuk manajemen absensi, data pegawai, dan rekap kehadiran Batekhan Kemhan.
        </p>
        <div class="login-left-badge">
            <i class="fas fa-shield-alt"></i>
            Kementerian Pertahanan Republik Indonesia
        </div>
    </div>

    
    <div class="login-right">
        <div class="login-card">

            
            <div class="login-logo-mobile">
                <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="Logo"
                     onerror="this.src='https://awsimages.detik.net.id/community/media/visual/2022/01/21/logo-baru-kemhan-dok-istimewa_11.png?w=700'">
                <h1>BATEKHAN</h1>
                <p>Sistem Manajemen Kemhan RI</p>
            </div>

            <div class="login-divider"></div>

            
            <?php if(session('gagal') || $errors->any()): ?>
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo e(session('gagal') ?? $errors->first()); ?>

                </div>
            <?php endif; ?>

            
            <div class="login-tabs">
                <button type="button" class="login-tab-btn active" id="tab-nip" onclick="switchTab('nip')">
                    <i class="fas fa-id-card"></i> NIP / NRP
                </button>
                <button type="button" class="login-tab-btn" id="tab-email" onclick="switchTab('email')">
                    <i class="fas fa-envelope"></i> Email
                </button>
            </div>

            <form action="<?php echo e(route('login.post')); ?>" method="post" id="loginForm">
                <?php echo csrf_field(); ?>

                
                <div id="group-nip">
                    <div class="input-group-kemhan">
                        <label>NIP atau NRP</label>
                        <div class="input-wrap">
                            <input type="text" name="nip_nrp" id="nip_nrp"
                                   placeholder="Masukkan NIP atau NRP Anda"
                                   autocomplete="off">
                            <i class="fas fa-id-card input-icon"></i>
                        </div>
                    </div>
                </div>

                
                <div id="group-email" style="display:none;">
                    <div class="input-group-kemhan">
                        <label>Email</label>
                        <div class="input-wrap">
                            <input type="email" name="email" id="email"
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="email@kemhan.go.id"
                                   autocomplete="off">
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>
                    <div class="input-group-kemhan">
                        <label>Password</label>
                        <div class="input-wrap">
                            <input type="password" name="password" id="password"
                                   placeholder="Kata sandi Anda">
                            <i class="fas fa-lock input-icon"></i>
                        </div>
                    </div>
                    <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">Lupa Password?</a>
                </div>

                
                <button type="submit" class="btn-login" id="btnLogin">
                    <i class="fas fa-sign-in-alt"></i>
                    <span id="btnLoginText">Masuk</span>
                </button>

                
                <div class="register-link">
                    Belum punya akun?
                    <a href="<?php echo e(route('register')); ?>">Daftar Sekarang</a>
                </div>
            </form>

        </div>

        
        <p style="color:rgba(255,255,255,0.3);font-size:11px;margin-top:24px;text-align:center;font-family:'Inter',sans-serif;">
            &copy; <?php echo e(date('Y')); ?> Kementerian Pertahanan RI — Batekhan v2.0
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentTab = 'nip';

function switchTab(tab) {
    currentTab = tab;
    const nipGroup   = document.getElementById('group-nip');
    const emailGroup = document.getElementById('group-email');
    const tabNip     = document.getElementById('tab-nip');
    const tabEmail   = document.getElementById('tab-email');
    const nip        = document.getElementById('nip_nrp');
    const email      = document.getElementById('email');
    const pass       = document.getElementById('password');

    if (tab === 'nip') {
        nipGroup.style.display   = 'block';
        emailGroup.style.display = 'none';
        tabNip.classList.add('active');
        tabEmail.classList.remove('active');
        nip.disabled   = false; nip.setAttribute('required', 'required');
        email.disabled = true;  email.removeAttribute('required');
        pass.disabled  = true;  pass.removeAttribute('required');
    } else {
        nipGroup.style.display   = 'none';
        emailGroup.style.display = 'block';
        tabEmail.classList.add('active');
        tabNip.classList.remove('active');
        email.disabled = false; email.setAttribute('required', 'required');
        pass.disabled  = false; pass.setAttribute('required', 'required');
        nip.disabled   = true;  nip.removeAttribute('required');
    }
}

// Init
document.addEventListener('DOMContentLoaded', function() {
    switchTab('nip');

    // Submit loader
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn  = document.getElementById('btnLogin');
        const text = document.getElementById('btnLoginText');
        btn.disabled = true;
        text.innerHTML = '<i class="fas fa-circle-notch fa-spin-custom"></i> Memproses...';
    });

    // Flash messages
    <?php if(session('success')): ?>
        Swal.fire({ icon: 'success', title: "<?php echo e(session('success')); ?>", toast: true,
            position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
    <?php endif; ?>
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/auth/login.blade.php ENDPATH**/ ?>