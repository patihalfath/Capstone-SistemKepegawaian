<?php
    $userPhoto = asset('assets/img/avatar/avatar-1.png');
    if ($pegawai && $pegawai->foto) {
        $pathUploads = public_path('uploads/pegawai/' . $pegawai->foto);
        if (file_exists($pathUploads)) {
            $userPhoto = asset('uploads/pegawai/' . $pegawai->foto);
        }
    }
?>


<?php $__env->startSection('konten-title', 'Presensi Harian'); ?>

<?php $__env->startPush('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style>
    /* ── Header Banner ── */
    .home-banner {
        background: linear-gradient(135deg, #3a0000 0%, #810202 50%, #9b0303 80%, #6d0101 100%);
        border-radius: 20px;
        padding: 28px 30px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(129,2,2,0.35);
    }
    .home-banner::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: rgba(201,168,76,0.07);
    }
    .home-banner::after {
        content: '';
        position: absolute;
        bottom: -40px; left: 30%;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }
    .banner-greeting {
        font-size: 1.9rem;
        font-weight: 800;
        color: #C9A84C !important;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.3px;
        text-shadow: 0 2px 12px rgba(0,0,0,0.18);
    }
    .banner-sub {
        font-size: 14.5px;
        color: rgba(255,255,255,0.65);
        margin-top: 4px;
        letter-spacing: 0.2px;
    }
    .banner-datetime {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 100px;
        padding: 8px 18px;
        margin-top: 16px;
        backdrop-filter: blur(4px);
    }
    .banner-date-text {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,0.85);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .banner-divider { width: 1px; height: 18px; background: rgba(255,255,255,0.2); }
    .banner-clock {
        font-size: 18px;
        font-weight: 800;
        color: #C9A84C;
        letter-spacing: 2px;
        font-variant-numeric: tabular-nums;
    }

    /* ── Monitoring Card ── */
    .monitoring-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        height: 100%;
    }
    .monitoring-header {
        background: linear-gradient(135deg, #810202, #5a0000);
        padding: 16px 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .monitoring-header h5 {
        color: #fff !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }
    .monitoring-body {
        padding: 24px 22px;
    }

    /* ── Profile Display ── */
    .profile-display {
        text-align: center;
        padding: 10px 0 20px;
    }
    .profile-display img {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #C9A84C;
        box-shadow: 0 6px 20px rgba(201,168,76,0.3);
        margin-bottom: 12px;
    }
    .profile-display h4 {
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #1a1a2e !important;
        margin: 0 0 4px !important;
    }
    .profile-display p {
        font-size: 12px;
        color: #6B7280;
        margin: 0 0 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .status-badge.hadir    { background: #e8f5e9; color: #2e7d32; }
    .status-badge.terlambat { background: #fff8e1; color: #f57c00; }
    .status-badge.izin     { background: #e3f2fd; color: #1565c0; }
    .status-badge.sakit    { background: #f3e5f5; color: #6a1b9a; }

    /* ── Standby Message ── */
    .standby-box {
        text-align: center;
        padding: 20px 0 30px;
    }
    .standby-icon {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff0f0, #ffe0e0);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        font-size: 30px;
        color: #810202;
    }
    .standby-text {
        font-size: 14px;
        color: #9CA3AF;
        font-weight: 500;
    }

    /* ── Time Columns ── */
    .time-cols { display: flex; gap: 12px; margin-top: 20px; }
    .time-col {
        flex: 1;
        background: #F9FAFB;
        border-radius: 14px;
        padding: 14px 10px;
        text-align: center;
        border: 1.5px solid #F3F4F6;
        transition: all 0.2s;
    }
    .time-col:hover { border-color: #810202; background: #fff; }
    .time-col label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #9CA3AF;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }
    .time-col .time-val {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a2e;
        letter-spacing: 1px;
        font-variant-numeric: tabular-nums;
    }
    .time-col .time-val.empty { color: #D1D5DB; }

    /* ── Action Buttons ── */
    .action-buttons { display: flex; gap: 10px; margin-top: 20px; }
    .action-buttons > * { flex: 1; }

    .btn-absen {
        padding: 14px 10px;
        border: none;
        border-radius: 14px;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        width: 100%;
        letter-spacing: 0.3px;
    }
    .btn-absen-masuk {
        background: linear-gradient(135deg, #810202, #5a0000);
        color: #fff;
        box-shadow: 0 6px 20px rgba(129,2,2,0.35);
    }
    .btn-absen-masuk:hover {
        background: linear-gradient(135deg, #9b0303, #810202);
        box-shadow: 0 8px 24px rgba(129,2,2,0.45);
        transform: translateY(-2px);
    }
    .btn-absen-keluar {
        background: linear-gradient(135deg, #C9A84C, #a07c28);
        color: #fff;
        box-shadow: 0 6px 20px rgba(201,168,76,0.35);
    }
    .btn-absen-keluar:hover {
        background: linear-gradient(135deg, #e8c96a, #C9A84C);
        box-shadow: 0 8px 24px rgba(201,168,76,0.45);
        transform: translateY(-2px);
        color: #fff;
    }
    .btn-absen-izin {
        background: #F9FAFB;
        color: #374151;
        border: 1.5px solid #E5E7EB;
    }
    .btn-absen-izin:hover {
        background: #fff0f0;
        border-color: #810202;
        color: #810202;
        transform: translateY(-2px);
    }
    .btn-absen-disabled {
        background: #F3F4F6;
        color: #9CA3AF;
        cursor: not-allowed;
    }
    .btn-absen-done {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #2e7d32;
        border: 1.5px solid #a5d6a7;
        cursor: default;
    }

    /* ── Info Card (right column) ── */
    .info-card {
        background: #fff;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        margin-bottom: 16px;
    }
    .info-card-title {
        font-size: 13px;
        font-weight: 800;
        color: #1a1a2e;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-card-title i { color: #810202; }

    /* Jadwal row */
    .jadwal-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #F3F4F6;
        font-size: 13px;
    }
    .jadwal-row:last-child { border: none; }
    .jadwal-label { color: #6B7280; font-weight: 500; }
    .jadwal-val { font-weight: 700; color: #1a1a2e; }

    /* ── Modal Izin ── */
    .modal-content { border-radius: 20px !important; overflow: hidden; border: none; }
    .modal-header {
        background: linear-gradient(135deg, #810202, #5a0000) !important;
        color: #fff !important;
        border: none;
        padding: 20px 24px;
    }
    .modal-header .modal-title { font-weight: 700; font-size: 15px; }
    .modal-header .close { color: rgba(255,255,255,0.8) !important; text-shadow: none; }
    .modal-header .close:hover { color: #fff !important; }
    .modal-body { padding: 24px; }
    .modal-footer { background: #F9FAFB; border-top: 1px solid #F3F4F6; padding: 16px 24px; }
    .modal { background: rgba(0,0,0,0.65); }
    .modal-backdrop { display: none !important; }

    /* Hide utility */
    .hide { display: none !important; }
</style>
<?php $__env->stopPush(); ?>


<?php $__env->startSection('konten-header'); ?>
<div class="home-banner" style="margin-bottom:24px;">
    <div style="position:relative;z-index:1;">
        <?php
            $hour   = date('H');
            $sapaan = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        ?>
        <h2 class="banner-greeting">
            <?php echo e($sapaan); ?>, <?php echo e($pegawai->nama_pegawai ?? Auth::user()->name); ?>! 👋
        </h2>
        <p class="banner-sub">Pastikan absensi Anda tercatat tepat waktu setiap hari kerja.</p>
        <div class="banner-datetime">
            <span class="banner-date-text">
                <i class="far fa-calendar-alt" style="margin-right:6px;"></i>
                <?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?>

            </span>
            <div class="banner-divider"></div>
            <span class="banner-clock" id="live_clock_dashboard">00:00:00</span>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('konten-main'); ?>
<div class="row">

    
    <div class="col-lg-7 mb-4">
        <div class="monitoring-card">
            <div class="monitoring-header">
                <i class="fas fa-fingerprint" style="color:#C9A84C;font-size:16px;"></i>
                <h5>Panel Absensi Harian</h5>
                <span style="margin-left:auto;background:rgba(201,168,76,0.2);color:#C9A84C;font-size:11px;font-weight:700;padding:4px 10px;border-radius:100px;text-transform:uppercase;letter-spacing:0.5px;">
                    <?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY')); ?>

                </span>
            </div>
            <div class="monitoring-body">

                
                <div id="standby-box" class="standby-box <?php echo e($absen_hari_ini ? 'hide' : ''); ?>">
                    <div class="standby-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <p class="standby-text">Silakan lakukan absensi untuk hari ini...</p>
                </div>

                <div id="profile-display" class="profile-display <?php echo e(!$absen_hari_ini ? 'hide' : ''); ?>">
                    <img src="<?php echo e($userPhoto); ?>" alt="Foto"
                         onerror="this.src='<?php echo e(asset('assets/img/avatar/avatar-1.png')); ?>'">
                    <h4><?php echo e($pegawai->nama_pegawai ?? Auth::user()->name); ?></h4>
                    <p><?php echo e($pegawai->jabatan->jabatan ?? 'Staf Kemhan'); ?></p>
                    <div class="status-badge <?php echo e(strtolower($absen_hari_ini->status ?? 'hadir')); ?>" id="view_status">
                        <i class="fas fa-circle" style="font-size:7px;"></i>
                        <?php echo e(strtoupper($absen_hari_ini->status ?? '-')); ?>

                    </div>
                </div>

                
                <div class="time-cols">
                    <div class="time-col">
                        <label><i class="fas fa-sign-in-alt" style="color:#2e7d32;margin-right:4px;"></i>Masuk</label>
                        <div class="time-val <?php echo e($absen_hari_ini && $absen_hari_ini->waktu_masuk ? '' : 'empty'); ?>" id="view_masuk">
                            <?php echo e($absen_hari_ini && $absen_hari_ini->waktu_masuk ? \Carbon\Carbon::parse($absen_hari_ini->waktu_masuk)->format('H:i') : '--:--'); ?>

                        </div>
                    </div>
                    <div class="time-col">
                        <label><i class="fas fa-sign-out-alt" style="color:#810202;margin-right:4px;"></i>Keluar</label>
                        <div class="time-val <?php echo e($absen_hari_ini && $absen_hari_ini->waktu_keluar ? '' : 'empty'); ?>" id="view_keluar">
                            <?php echo e($absen_hari_ini && $absen_hari_ini->waktu_keluar ? \Carbon\Carbon::parse($absen_hari_ini->waktu_keluar)->format('H:i') : '--:--'); ?>

                        </div>
                    </div>
                </div>

                
                <div class="action-buttons" id="btn-action-area">

                    
                    <div id="btn-main-container" style="flex:1.5;">
                        <?php if(!$absen_hari_ini): ?>
                            <form id="form-absen-masuk">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-absen btn-absen-masuk">
                                    <i class="fas fa-sign-in-alt"></i> Absen Masuk
                                </button>
                            </form>
                        <?php elseif(in_array($absen_hari_ini->status, ['Izin', 'Sakit'])): ?>
                            <button class="btn-absen btn-absen-disabled" disabled>
                                <i class="fas fa-info-circle"></i>
                                <?php echo e(strtoupper($absen_hari_ini->status)); ?>

                            </button>
                        <?php elseif($absen_hari_ini && !$absen_hari_ini->waktu_keluar): ?>
                            <form id="form-absen-keluar">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-absen btn-absen-keluar">
                                    <i class="fas fa-sign-out-alt"></i> Absen Keluar
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn-absen btn-absen-done" disabled>
                                <i class="fas fa-check-circle"></i> Presensi Selesai
                            </button>
                        <?php endif; ?>
                    </div>

                    
                    <?php if(!$absen_hari_ini || ($absen_hari_ini && !$absen_hari_ini->waktu_keluar && !in_array($absen_hari_ini->status, ['Izin', 'Sakit']))): ?>
                    <div id="btn-izin-container" style="flex:1;">
                        <button type="button" class="btn-absen btn-absen-izin"
                                onclick="$('#modalIzin').modal('show')">
                            <i class="fas fa-file-medical-alt"></i> Izin
                        </button>
                    </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>

    
    <div class="col-lg-5 mb-4">

        
        <div class="info-card" style="text-align:center;padding:28px 22px;">
            <img src="<?php echo e($userPhoto); ?>" alt=""
                 style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #C9A84C;margin-bottom:12px;"
                 onerror="this.src='<?php echo e(asset('assets/img/avatar/avatar-1.png')); ?>'">
            <div style="font-size:15px;font-weight:800;color:#1a1a2e;">
                <?php echo e($pegawai->nama_pegawai ?? Auth::user()->name); ?>

            </div>
            <div style="font-size:11px;font-weight:600;color:#6B7280;text-transform:uppercase;letter-spacing:0.5px;margin:4px 0 10px;">
                <?php echo e($pegawai->jabatan->jabatan ?? 'Staf Kemhan'); ?>

            </div>
            <span style="background:#fff0f0;color:#810202;font-size:11px;font-weight:700;padding:4px 14px;border-radius:100px;">
                <?php echo e($pegawai->nip ?? ($pegawai->nrp ?? 'NIP/NRP -')); ?>

            </span>
        </div>

        
        <a href="<?php echo e(route('absen.detail')); ?>" style="display:block;text-decoration:none;">
            <div class="info-card" style="display:flex;align-items:center;gap:16px;padding:18px 22px;border:2px solid transparent;transition:all 0.2s;"
                 onmouseover="this.style.borderColor='#810202'" onmouseout="this.style.borderColor='transparent'">
                <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#810202,#5a0000);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-history" style="color:#C9A84C;font-size:18px;"></i>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:#1a1a2e;">Riwayat Absensi</div>
                    <div style="font-size:12px;color:#6B7280;margin-top:2px;">Lihat seluruh histori absensi</div>
                </div>
                <i class="fas fa-chevron-right" style="color:#9CA3AF;margin-left:auto;"></i>
            </div>
        </a>

    </div>
</div>


<div class="modal fade" id="modalIzin" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-xl">
            <div class="modal-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="fas fa-file-medical-alt" style="font-size:18px;color:#C9A84C;"></i>
                    <h5 class="modal-title">Pengajuan Izin / Sakit</h5>
                </div>
                <button type="button" class="close" onclick="$('#modalIzin').modal('hide')">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-pengajuan-izin" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold" style="font-size:13px;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;">Jenis Pengajuan</label>
                        <div style="display:flex;gap:10px;margin-top:8px;">
                            <label style="flex:1;cursor:pointer;">
                                <input type="radio" name="status" value="Izin" id="r-izin" checked style="display:none;">
                                <div class="izin-option" onclick="selectIzin('Izin')"
                                     style="border:2px solid #810202;border-radius:12px;padding:14px;text-align:center;background:#fff0f0;transition:all 0.2s;">
                                    <i class="fas fa-envelope-open-text" style="font-size:20px;color:#810202;margin-bottom:6px;display:block;"></i>
                                    <div style="font-size:13px;font-weight:700;color:#810202;">Izin</div>
                                    <div style="font-size:11px;color:#9CA3AF;">Urusan Keluarga/Lainnya</div>
                                </div>
                            </label>
                            <label style="flex:1;cursor:pointer;">
                                <input type="radio" name="status" value="Sakit" id="r-sakit" style="display:none;">
                                <div class="izin-option" onclick="selectIzin('Sakit')"
                                     style="border:2px solid #E5E7EB;border-radius:12px;padding:14px;text-align:center;background:#F9FAFB;transition:all 0.2s;">
                                    <i class="fas fa-heartbeat" style="font-size:20px;color:#9CA3AF;margin-bottom:6px;display:block;"></i>
                                    <div style="font-size:13px;font-weight:700;color:#374151;">Sakit</div>
                                    <div style="font-size:11px;color:#9CA3AF;">Lampirkan surat dokter</div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label style="font-size:12px;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:0.5px;">Keterangan / Alasan</label>
                        <textarea class="form-control" name="note" rows="3" required
                                  placeholder="Jelaskan alasan secara singkat..." style="resize:none;"></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label style="font-size:12px;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:0.5px;">Lampiran Bukti
                            <span style="font-weight:500;text-transform:none;letter-spacing:0;">(Opsional)</span>
                        </label>
                        <input type="file" class="form-control" name="attachment" accept="image/*,application/pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm"
                            style="background:#F3F4F6;border-radius:10px;color:#374151;padding:9px 18px;font-weight:600;"
                            onclick="$('#modalIzin').modal('hide')">Batal</button>
                    <button type="submit" class="btn btn-sm" id="btn-submit-izin"
                            style="background:linear-gradient(135deg,#810202,#5a0000);color:#fff;border-radius:10px;padding:9px 20px;font-weight:700;border:none;">
                        <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
let isSubmitting = false;

function selectIzin(type) {
    document.getElementById('r-izin').checked  = (type === 'Izin');
    document.getElementById('r-sakit').checked = (type === 'Sakit');
    document.querySelectorAll('.izin-option').forEach((el, i) => {
        const isActive = (i === 0 && type === 'Izin') || (i === 1 && type === 'Sakit');
        el.style.border  = isActive ? '2px solid #810202' : '2px solid #E5E7EB';
        el.style.background = isActive ? '#fff0f0' : '#F9FAFB';
        el.querySelector('i').style.color = isActive ? '#810202' : '#9CA3AF';
        el.querySelector('div').style.color = isActive ? '#810202' : '#374151';
    });
}

function showProfileFeedback(callback) {
    $('#standby-box').addClass('hide');
    $('#profile-display').removeClass('hide');
    setTimeout(() => {
        $('#profile-display').addClass('hide');
        $('#standby-box').removeClass('hide');
        if (callback) callback();
    }, 3000);
}

// ABSEN MASUK
$(document).on('submit', '#form-absen-masuk', function(e) {
    e.preventDefault();
    if (isSubmitting) return;
    let btn = $(this).find('button');
    isSubmitting = true;
    btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin"></i> Memproses...');

    $.ajax({
        url: "<?php echo e(route('absen.masukStore')); ?>", type: "POST", data: $(this).serialize(),
        success: function(res) {
            Swal.fire({ icon: 'success', title: 'Berhasil Masuk!', text: 'Status: ' + res.data.status, timer: 1800, showConfirmButton: false });
            $('#view_status').html('<i class="fas fa-circle" style="font-size:7px;"></i> ' + res.data.status).attr('class', 'status-badge hadir');
            $('#view_masuk').text(res.data.masuk.substr(0,5)).removeClass('empty');
            $('#btn-main-container').html(`
                <form id="form-absen-keluar"><input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                <button type="submit" class="btn-absen btn-absen-keluar"><i class="fas fa-sign-out-alt"></i> Absen Keluar</button></form>
            `);
            showProfileFeedback();
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan' });
            btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt"></i> Absen Masuk');
        },
        complete: function() { isSubmitting = false; }
    });
});

// ABSEN KELUAR
$(document).on('submit', '#form-absen-keluar', function(e) {
    e.preventDefault();
    if (isSubmitting) return;
    let btn = $(this).find('button');
    isSubmitting = true;
    btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin"></i> Memproses...');

    $.ajax({
        url: "<?php echo e(route('absen.keluarStore')); ?>", type: "POST", data: $(this).serialize(),
        success: function(res) {
            Swal.fire({ icon: 'success', title: 'Berhasil Keluar!', timer: 1800, showConfirmButton: false });
            $('#view_keluar').text(res.data.keluar.substr(0,5)).removeClass('empty');
            $('#btn-action-area').html(`
                <button class="btn-absen btn-absen-done" disabled style="flex:1;">
                    <i class="fas fa-check-circle"></i> Presensi Selesai
                </button>
            `);
            showProfileFeedback();
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan' });
            btn.prop('disabled', false).html('<i class="fas fa-sign-out-alt"></i> Absen Keluar');
        },
        complete: function() { isSubmitting = false; }
    });
});

// IZIN / SAKIT
$(document).on('submit', '#form-pengajuan-izin', function(e) {
    e.preventDefault();
    let btn = $('#btn-submit-izin');
    btn.prop('disabled', true).html('<i class="fas fa-circle-notch fa-spin"></i> Mengirim...');

    $.ajax({
        url: "<?php echo e(route('absen.izinStore')); ?>", type: "POST",
        data: new FormData(this), processData: false, contentType: false,
        success: function() {
            $('#modalIzin').modal('hide');
            Swal.fire({ icon: 'success', title: 'Pengajuan Terkirim!', timer: 1800, showConfirmButton: false });
            setTimeout(() => location.reload(), 1900);
        },
        error: function(xhr) {
            btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Kirim Pengajuan');
            Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan' });
        }
    });
});

// Live Clock
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('live_clock_dashboard');
    if (!el) return;
    const tick = () => {
        const now = new Date();
        el.textContent = [now.getHours(), now.getMinutes(), now.getSeconds()]
            .map(v => String(v).padStart(2, '0')).join(':');
    };
    tick();
    setInterval(tick, 1000);

    // Init radio
    selectIzin('Izin');
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/user/home.blade.php ENDPATH**/ ?>