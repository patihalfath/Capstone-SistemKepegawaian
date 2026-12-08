<?php $__env->startSection('konten-title', 'Detail Absen'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        /* Card Stats — Kemhan Palette */
        .card-stat {
            border: none;
            border-radius: 16px;
            color: white;
            padding: 22px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.10);
        }

        /* Izin → Maroon Accent */
        .bg-izin {
            background: linear-gradient(135deg, #810202 0%, #5a0000 100%) !important;
        }

        /* Sakit → Gold */
        .bg-sakit {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%) !important;
        }

        /* Total Hadir → Deep Maroon */
        .bg-total {
            background: linear-gradient(135deg, #6d0101 0%, #3a0000 100%) !important;
        }

        .card-stat .inner h3 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            color: #fff;
        }

        .card-stat .inner p {
            font-size: 11px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            color: rgba(255,255,255,0.85);
        }

        .card-stat .icon {
            font-size: 35px;
            opacity: 0.25;
            color: #fff;
        }

        /* Card Header — pastikan teks terbaca di atas background putih */
        .card-header h4 {
            color: #1a252f !important;
            font-weight: 700 !important;
        }

        /* Riwayat Item */
        .history-item {
            border-left: 4px solid #810202;
            padding: 15px;
            background: #fff;
            border-radius: 10px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            display: grid;
            grid-template-columns: 1.5fr 1.2fr 1fr;
            align-items: center;
            gap: 10px;
        }

        /* TTD Container */
        .ttd-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
        }

        .ttd-container img {
            max-height: 60px;
            max-width: 100px;
            object-fit: contain;
        }

        .cal-icon {
            width: 40px;
            text-align: center;
        }

        .cal-icon i {
            border: 1px solid #e5e7eb;
            padding: 8px;
            border-radius: 8px;
            font-size: 18px;
            color: #810202;
        }

        .text-date {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }

        .text-day {
            font-size: 12px;
            color: #64748b;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .history-item {
                grid-template-columns: 1.5fr 1.5fr 0.8fr;
                padding: 10px;
            }
            .ttd-container img { max-height: 40px; max-width: 60px; }
            .text-date { font-size: 11px !important; }
            .text-day  { font-size: 10px !important; }
            .cal-icon  { display: none; }
            .ttd-container { width: 40px; height: 25px; }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('konten-main'); ?>
    
    <div class="row">
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-stat bg-izin">
                <div class="inner">
                    <h3><?php echo e($stats['izin']); ?></h3>
                    <p>Total Izin</p>
                </div>
                <div class="icon"><i class="fas fa-envelope-open-text"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card-stat bg-sakit">
                <div class="inner">
                    <h3><?php echo e($stats['sakit']); ?></h3>
                    <p>Total Sakit</p>
                </div>
                <div class="icon"><i class="fas fa-medkit"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12 col-12">
            <div class="card-stat bg-total">
                <div class="inner">
                    <h3><?php echo e($stats['total_absen']); ?></h3>
                    <p>Total Kehadiran</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom">
            <h4>Riwayat Absensi</h4>
        </div>
        <div class="card-body">
            <?php if($pegawai): ?>
                <?php $__empty_1 = true; $__currentLoopData = $pegawai->attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="history-item">
                        
                        <div class="d-flex align-items-center">
                            <div class="mr-3 cal-icon"><i class="far fa-calendar-alt"></i></div>
                            <div>
                                <div class="text-date"><?php echo e($item->date->translatedFormat('d F Y')); ?></div>
                                <div class="text-day"><?php echo e($item->date->translatedFormat('l')); ?></div>
                            </div>
                        </div>

                        
                        <div class="text-center">
                            <div class="mb-1">
                                <span class="badge badge-<?php echo e($item->status_color); ?>"><?php echo e(strtoupper($item->status_label)); ?></span>
                            </div>
                            <div class="d-flex align-items-center justify-content-center" style="gap: 10px;">
                                <div class="text-center">
                                    <small class="d-block text-muted" style="font-size: 8px;">MASUK</small>
                                    <b
                                        style="font-size: 11px;"><?php echo e($item->waktu_masuk ? \Carbon\Carbon::parse($item->waktu_masuk)->format('H:i') : '--:--'); ?></b>
                                </div>
                                <div style="width: 1px; background: #eee; height: 15px;"></div>
                                <div class="text-center">
                                    <small class="d-block text-muted" style="font-size: 8px;">KELUAR</small>
                                    <b
                                        style="font-size: 11px;"><?php echo e($item->waktu_keluar ? \Carbon\Carbon::parse($item->waktu_keluar)->format('H:i') : '--:--'); ?></b>
                                </div>
                            </div>
                        </div>

                        
                        <div class="ttd-container text-right">
                            <?php if($pegawai->tanda_tangan): ?>
                                
                                <img src="<?php echo e(asset('uploads/pegawai/' . $pegawai->tanda_tangan)); ?>"
                                    alt="TTD <?php echo e($pegawai->nama); ?>" style="max-width: 80px; height: auto;">
                            <?php else: ?>
                                <div style="color:#ccc; font-size: 12px;">
                                    <i class="fas fa-pen-nib"></i><br>
                                    <small>Tanpa TTD</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-5">
                        <p class="text-muted">Belum ada riwayat absensi.</p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                
                <div class="text-center py-5">
                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Data pegawai tidak ditemukan. Silakan hubungi administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/user/absensi/detailabsenpegawai.blade.php ENDPATH**/ ?>