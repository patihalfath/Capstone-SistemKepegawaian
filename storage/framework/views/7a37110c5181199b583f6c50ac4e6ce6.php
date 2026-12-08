<?php $__env->startSection('konten-title', 'Dashboard'); ?>

<?php $__env->startSection('konten-header'); ?>
    <div class="section-header border-0 bg-transparent p-0 mb-5"
        style="display: block !important; box-shadow: none !important;">
        <div class="card shadow-sm"
            style="border-radius: 15px; background: linear-gradient(135deg, #810202 0%, #810202 100%) !important; border: none; margin: 0 !important; overflow: hidden;">
            <div class="card-body p-4 text-center">
                <?php
                    $hour = date('H');
                    $sapaan =
                        $hour < 11
                            ? 'Selamat Pagi'
                            : ($hour < 15
                                ? 'Selamat Siang'
                                : ($hour < 18
                                    ? 'Selamat Sore'
                                    : 'Selamat Malam'));
                ?>
                <div class="greeting-wrapper mb-4">
                    <h2 class="mb-1 font-weight-bold"
                        style="letter-spacing: -0.5px; font-size: 1.6rem; color: #fff !important;">
                        <?php echo e($sapaan); ?>,
                        <?php echo e(optional(\App\Models\Pegawai::withoutGlobalScope('non_admin')->where('user_id', Auth::id())->first())->nama_pegawai ?? Auth::user()->name); ?>👋
                    </h2>
                </div>
                <div class="datetime-wrapper d-flex align-items-center justify-content-center">
                    <div
                        style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 30px; display: flex; align-items: center; border: 1px solid rgba(255,255,255,0.3);">
                        <div class="date-part pr-3 border-right border-white-50"
                            style="font-size: 11px; font-weight: 600; color: #fff; text-transform: uppercase;">
                            <i class="far fa-calendar-alt mr-2"></i> <?php echo e(\Carbon\Carbon::now()->isoFormat('D MMM YYYY')); ?>

                        </div>
                        <div class="time-part pl-3"
                            style="font-size: 13px; font-weight: 700; color: #fff; letter-spacing: 1px;">
                            <span id="live_clock_dashboard">00:00:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('konten-main'); ?>
    <div class="row">
        
        <?php
            $stats = [
                [
                    'label' => 'Total Pegawai',
                    'value' => $pegawaiCount ?? 0,
                    'icon'  => 'fa-users',
                    'gradient' => 'linear-gradient(135deg, #810202 0%, #5a0000 100%)',
                    'text' => '#ffffff'
                ],
                [
                    'label' => 'Belum Absen',
                    'value' => $absentCount ?? 0,
                    'icon'  => 'fa-user-times',
                    'gradient' => 'linear-gradient(135deg, #fff 0%, #fdfbfb 100%)',
                    'text' => '#810202'
                ],
                [
                    'label' => 'Hadir Hari Ini',
                    'value' => $presentLateCount ?? 0,
                    'icon'  => 'fa-user-check',
                    'gradient' => 'linear-gradient(135deg, #d4af37 0%, #b8860b 100%)',
                    'text' => '#ffffff'
                ],
                [
                    'label' => 'Total Jabatan',
                    'value' => \App\Models\Jabatan::count() ?? 0,
                    'icon'  => 'fa-briefcase',
                    'gradient' => 'linear-gradient(135deg, #fff 0%, #fdfbfb 100%)',
                    'text' => '#810202'
                ]
            ];
        ?>

        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-6 mb-4">
                <div class="card border-0 h-100"
                    style="background: <?php echo e($stat['gradient']); ?>; color: <?php echo e($stat['text']); ?>; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="mb-1 font-weight-bold" style="font-size: 2rem;"><?php echo e($stat['value']); ?></h2>
                            <small style="font-size: 11px; font-weight: 700; text-transform: uppercase; display: block; opacity: 0.85; letter-spacing: 0.5px;">
                                <?php echo e($stat['label']); ?>

                            </small>
                        </div>
                        <div style="width: 50px; height: 50px; display: flex; justify-content: center; align-items: center; background: rgba(255,255,255,0.15); border-radius: 12px;">
                            <i class="fas <?php echo e($stat['icon']); ?>" style="font-size: 22px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="row">
        
        <div class="col-lg-12 col-12 mb-5">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                    <h4 class="text-dark mb-0 font-weight-bold" style="font-size: 18px;">Absensi Pegawai</h4>
                    <a href="<?php echo e(route('rekapdata.index')); ?>" class="btn btn-success shadow-sm"
                        style="border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-user mr-2"></i> Lihat Pegawai
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center py-3"
                                        style="width: 70px; color: #1a252f; border: none; font-size: 14px;">No</th>
                                    <th class="py-3" style="color: #1a252f; border: none; width: 450px; font-size: 14px;">
                                        Biodata Pegawai</th>
                                    <th class="text-center py-3" style="color: #1a252f; border: none; font-size: 14px;">
                                        Status & Waktu</th>
                                    <th class="text-center py-3" style="color: #1a252f; border: none; font-size: 14px;">
                                        Tanda Tangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dataP): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $attendance = $dataP->attendances->first(); ?>
                                    <tr style="border-bottom: 1px solid #f4f6f9;">
                                        <td class="text-center align-middle border-0" style="font-size: 14px;">
                                            <?php echo e($index + 1); ?></td>

                                        <td class="align-middle border-0" style="padding-top: 20px; padding-bottom: 20px;">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <?php
                                                        $userPhoto = asset('assets/img/avatar/avatar-1.png');
                                                        if ($dataP->foto) {
                                                            if (file_exists(public_path('uploads/pegawai/' . $dataP->foto))) {
                                                                $userPhoto = asset('uploads/pegawai/' . $dataP->foto);
                                                            } elseif (file_exists(public_path('storage/' . $dataP->foto))) {
                                                                $userPhoto = asset('storage/' . $dataP->foto);
                                                            }
                                                        }
                                                    ?>
                                                    <img src="<?php echo e($userPhoto); ?>" class="rounded-circle shadow-sm"
                                                        width="55" height="55"
                                                        style="object-fit: cover; border: 2px solid #eee;">
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold"
                                                        style="font-size: 16px; color: #1a252f; margin-bottom: 10px;">
                                                        <?php echo e($dataP->nama_pegawai); ?>

                                                    </div>

                                                    <div
                                                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px 30px; width: 420px;">
                                                        <div class="d-flex flex-column" style="gap: 5px; min-height: 40px;">
                                                            <?php if($dataP->nip): ?>
                                                                <div style="display: flex; align-items: center; font-size: 12px;">
                                                                    <i class="fas fa-id-card text-info mr-2" style="width: 16px; text-align: center;"></i>
                                                                    <span style="width: 35px; font-weight: 700; color: #008294;">NIP</span>
                                                                    <span class="mr-2">:</span>
                                                                    <b class="text-dark"><?php echo e($dataP->nip); ?></b>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if($dataP->pangkat): ?>
                                                                <div style="display: flex; align-items: center; font-size: 12px;">
                                                                    <i class="fas fa-award text-primary mr-2" style="width: 16px; text-align: center;"></i>
                                                                    <span style="width: 35px; font-weight: 700; color: #007bff;">PKT</span>
                                                                    <span class="mr-2">:</span>
                                                                    <b class="text-dark"><?php echo e($dataP->pangkat); ?></b>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="d-flex flex-column" style="gap: 5px; min-height: 40px;">
                                                            <?php if($dataP->nrp): ?>
                                                                <div style="display: flex; align-items: center; font-size: 12px;">
                                                                    <i class="fas fa-id-badge text-success mr-2" style="width: 16px; text-align: center;"></i>
                                                                    <span style="width: 35px; font-weight: 700; color: #28a745;">NRP</span>
                                                                    <span class="mr-2">:</span>
                                                                    <b class="text-dark"><?php echo e($dataP->nrp); ?></b>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if($dataP->gol): ?>
                                                                <div style="display: flex; align-items: center; font-size: 12px;">
                                                                    <i class="fas fa-layer-group text-warning mr-2" style="width: 16px; text-align: center;"></i>
                                                                    <span style="width: 35px; font-weight: 700; color: #f39c12;">GOL</span>
                                                                    <span class="mr-2">:</span>
                                                                    <b class="text-dark"><?php echo e($dataP->gol); ?></b>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>

                                                    <div class="mt-2"
                                                        style="font-size: 11px; font-weight: 800; color: #0aaeac; text-transform: uppercase;">
                                                        <i class="fas fa-briefcase mr-1"></i>
                                                        <?php echo e($dataP->jabatan->jabatan ?? 'STAF'); ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="align-middle text-center border-0">
                                            <?php if($attendance): ?>
                                                <?php
                                                    $status = $attendance->status;
                                                    $badgeColor = $status == 'Hadir' ? 'success' : ($status == 'Terlambat' ? 'warning' : 'info');
                                                    $statusText = method_exists($attendance, 'getStatusInIndonesian') ? $attendance->getStatusInIndonesian() : $status;
                                                ?>
                                                <div class="mb-2">
                                                    <span class="badge badge-<?php echo e($badgeColor); ?> shadow-sm"
                                                        style="border-radius: 6px; font-size: 10px; padding: 5px 12px;">
                                                        <?php echo e(strtoupper($statusText)); ?>

                                                    </span>
                                                </div>
                                                <div class="d-flex justify-content-center align-items-center" style="gap: 15px;">
                                                    <div class="text-center">
                                                        <small class="d-block text-muted" style="font-size: 9px; font-weight: 800;">MASUK</small>
                                                        <b class="text-success" style="font-size: 13px;"><?php echo e($attendance->waktu_masuk ? \Carbon\Carbon::parse($attendance->waktu_masuk)->format('H:i') : '--:--'); ?></b>
                                                    </div>
                                                    <div style="width: 1px; background: #eee; height: 25px;"></div>
                                                    <div class="text-center">
                                                        <small class="d-block text-muted" style="font-size: 9px; font-weight: 800;">KELUAR</small>
                                                        <b class="text-danger" style="font-size: 13px;"><?php echo e($attendance->waktu_keluar ? \Carbon\Carbon::parse($attendance->waktu_keluar)->format('H:i') : '--:--'); ?></b>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge badge-light text-muted"
                                                    style="font-size: 10px; border: 1px dashed #ccc; padding: 5px 12px;">BELUM ABSEN</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center align-middle border-0">
                                            <?php if($dataP->tanda_tangan): ?>
                                                <div class="p-1 d-inline-block" style="background: transparent;">
                                                    <img src="<?php echo e(asset('uploads/pegawai/' . $dataP->tanda_tangan)); ?>"
                                                        alt="TTD"
                                                        style="height: 55px; width: auto; max-width: 130px; filter: contrast(130%) brightness(100%); mix-blend-mode: multiply;"
                                                        onerror="this.onerror=null; this.src='<?php echo e(asset('assets/img/avatar/avatar-1.png')); ?>'; this.style.opacity='0.2';">
                                                </div>
                                            <?php else: ?>
                                                <div class="text-muted" style="font-size: 10px; opacity: 0.6;">
                                                    <i class="fas fa-pen-nib d-block mb-1" style="font-size: 16px;"></i>
                                                    TIDAK ADA TTD
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .task-desc-raksasa {
            font-size: 22px !important;
            line-height: 1.6 !important;
            color: #1a252f !important;
            font-weight: 500 !important;
        }

        @media (max-width: 767.98px) {
            .task-desc-raksasa { font-size: 18px !important; }
            .greeting-wrapper h2 { font-size: 1.3rem !important; }
            .table td, .table th { padding: 12px 10px !important; }
        }
    </style>

    <script>
        function startClock() {
            const el = document.getElementById('live_clock_dashboard');
            if (!el) return;
            setInterval(() => {
                const now = new Date();
                el.textContent = now.getHours().toString().padStart(2, '0') + ':' +
                    now.getMinutes().toString().padStart(2, '0') + ':' +
                    now.getSeconds().toString().padStart(2, '0');
            }, 1000);
        }
        document.addEventListener('DOMContentLoaded', startClock);
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/welcome.blade.php ENDPATH**/ ?>