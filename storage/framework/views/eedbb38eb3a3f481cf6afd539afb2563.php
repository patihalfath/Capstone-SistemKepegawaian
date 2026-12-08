<?php $__env->startSection('konten-title', 'Rekapdata'); ?>

<?php $__env->startSection('konten-main'); ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Global Font & Background */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }

        /* Modern Card Styling */
        .card-modern {
            border-radius: 20px !important;
            border: none;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
            background: #fff;
        }

        /* Maroon Gradient Header */
        .card-header-custom {
            background: linear-gradient(135deg, #800000 0%, #a50000 100%);
            padding: 20px 25px !important;
            border: none !important;
            color: #ffffff !important;
        }

        .card-header-custom h4 {
            color: #ffffff !important;
            font-weight: 800 !important;
            margin: 0 !important;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        /* Filter Area */
        .filter-wrapper {
            background: #fdfdfd;
            padding: 25px;
            border-bottom: 2px solid #f1f4f8;
        }

        .label-custom {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 8px;
            display: block;
        }

        .form-control-custom {
            border-radius: 10px !important;
            border: 1.5px solid #e2e8f0 !important;
            font-weight: 600;
            font-size: 14px;
            height: 50px;
        }

        /* Custom Button Group */
        .custom-btn-group {
            display: flex;
            height: 60px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-tampilkan,
        .btn-word {
            flex: 1;
            font-weight: 800;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none !important;
            border: none !important;
            color: #fff !important;
            cursor: pointer;
        }

        .btn-tampilkan {
            background: #800000 !important;
        }

        .btn-tampilkan:hover {
            background: #a50000 !important;
        }

        .btn-word {
            background: #00cc00 !important;
            border-radius: 0 15px 15px 0 !important;
        }

        .btn-word:hover {
            background: #00cc00 !important;
        }

        /* Table Styling */
        .table-rekap thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            color: #475569;
            padding: 15px;
        }

        .emp-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 15px;
        }

        .emp-role {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        /* Tanda Tangan Styling */
        .ttd-container {
            display: inline-block;
            vertical-align: middle;
        }

        .ttd-img {
            height: 45px;
            width: auto;
            max-width: 100px;
            /* Menghilangkan background putih TTD agar menyatu dengan tabel */
            mix-blend-mode: multiply;
            filter: contrast(125%) brightness(105%);
        }
    </style>

    <div class="card card-modern">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-clipboard-list mr-3" style="font-size: 20px;"></i>
                <h4>Data Rekapitulasi Absensi</h4>
            </div>
        </div>

        <div class="filter-wrapper">
            <form method="GET" class="row gx-3 align-items-end">
                <div class="col-md-3">
                    <label class="label-custom">Tipe Laporan</label>
                    <select name="type" class="form-control form-control-custom">
                        <option value="day" <?php echo e(request('type') == 'day' ? 'selected' : ''); ?>>Harian</option>
                        <option value="week" <?php echo e(request('type') == 'week' ? 'selected' : ''); ?>>Mingguan</option>
                        <option value="month" <?php echo e(request('type') == 'month' ? 'selected' : ''); ?>>Bulanan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="label-custom">Tanggal Utama</label>
                    <input type="date" name="date" class="form-control form-control-custom"
                        value="<?php echo e($dateInput); ?>">
                </div>

                <div class="col-md-3">
                    <label class="label-custom">Cari Pegawai</label>
                    <input type="text" name="search" class="form-control form-control-custom"
                        placeholder="Nama atau Jabatan..." value="<?php echo e($search); ?>">
                </div>

                <div class="col-md-3">
                    <label class="label-custom">&nbsp;</label>
                    <div class="custom-btn-group">
                        <button type="submit" class="btn-tampilkan">
                            <i class="fas fa-search"></i>
                            <span>Tampilkan</span>
                        </button>
                        <a href="<?php echo e(route('rekapdata.export', request()->query())); ?>" class="btn-word">
                            <i class="fas fa-file-excel"></i>
                            <span>Excel</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-rekap mb-0 text-center">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th class="text-left" style="min-width: 250px;">Pegawai</th>
                            <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $namaHariEng = $d->format('l');
                                    $mapHari = [
                                        'Monday' => 'Senin',
                                        'Tuesday' => 'Selasa',
                                        'Wednesday' => 'Rabu',
                                        'Thursday' => 'Kamis',
                                        'Friday' => 'Jumat',
                                    ];
                                ?>
                                <th style="min-width: 110px;">
                                    <span><?php echo e($mapHari[$namaHariEng]); ?></span><br>
                                    <small class="font-weight-bold text-muted" style="font-size: 10px;">
                                        <?php echo e($d->format('d/m/Y')); ?>

                                    </small>
                                </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <th class="bg-success text-white align-middle">H</th>
                            <th class="bg-warning text-white align-middle">S</th>
                            <th class="bg-info text-white align-middle">I</th>
                            <th class="bg-danger text-white align-middle">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                // Kelompokkan absensi berdasarkan tanggal agar pencarian cepat
                                $attendanceByDate = $p->attendances->keyBy(function ($item) {
                                    return \Carbon\Carbon::parse($item->date)->format('Y-m-d');
                                });
                                $countH = 0;
                                $countS = 0;
                                $countI = 0;
                                $countA = 0;
                            ?>
                            <tr>
                                <td class="align-middle"><?php echo e($pegawai->firstItem() + $index); ?></td>
                                <td class="text-left align-middle">
                                    <div class="d-flex align-items-center">
                                        <?php
                                            $userPhoto = asset('assets/img/avatar/avatar-1.png');
                                            if ($p->foto) {
                                                $path = public_path('uploads/pegawai/' . $p->foto);
                                                $userPhoto = file_exists($path)
                                                    ? asset('uploads/pegawai/' . $p->foto)
                                                    : (file_exists(public_path('storage/' . $p->foto))
                                                        ? asset('storage/' . $p->foto)
                                                        : $userPhoto);
                                            }
                                        ?>
                                        <img src="<?php echo e($userPhoto); ?>" class="rounded-circle mr-3 border shadow-sm"
                                            style="width: 42px; height: 42px; object-fit: cover;">
                                        <div>
                                            <div class="emp-name"><?php echo e($p->nama_pegawai); ?></div>
                                            <div class="emp-role"><?php echo e($p->jabatan->jabatan ?? 'STAF'); ?></div>
                                        </div>
                                    </div>
                                </td>

                                <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $dateKey = $d->format('Y-m-d');
                                        $attendance = $attendanceByDate->get($dateKey);
                                        $status = $attendance ? $attendance->status : null;

                                        // Hitung total rekap
                                        if (in_array($status, ['Hadir', 'Terlambat'])) {
                                            $countH++;
                                        } elseif ($status == 'Sakit') {
                                            $countS++;
                                        } elseif ($status == 'Izin') {
                                            $countI++;
                                        } elseif ($status == 'Alpa') {
                                            $countA++;
                                        }
                                    ?>
                                    <td class="align-middle">
                                        <?php if($attendance): ?>
                                            <?php if(in_array($status, ['Hadir', 'Terlambat'])): ?>
                                                
                                                <?php if($p->tanda_tangan): ?>
                                                    <div class="ttd-container">
                                                        <img src="<?php echo e(asset('uploads/pegawai/' . $p->tanda_tangan)); ?>"
                                                            class="ttd-img" alt="TTD"
                                                            onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'badge\' style=\'width: 45px; height: 26px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50px; background-color: #48bb78; color: white; font-weight: 800;\'>H</span>';">
                                                    </div>
                                                <?php else: ?>
                                                    <span class="badge"
                                                        style="width: 45px; height: 26px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50px; background-color: #48bb78; color: white; font-weight: 800;">H</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                
                                                <?php
                                                    $bg_color = '#f56565'; // Default Merah (Alpa)
                                                    if ($status == 'Sakit') {
                                                        $bg_color = '#ffa500'; // Orange sesuai gambar
                                                    } elseif ($status == 'Izin') {
                                                        $bg_color = '#3abaf4'; // Biru Cerah (Cyan) sesuai gambar
                                                    }
                                                ?>

                                                <span class="badge"
                                                    style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-weight: 800; color: white; background-color: <?php echo e($bg_color); ?>;">
                                                    <?php echo e(substr($status, 0, 1)); ?>

                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted" style="opacity: 0.3;">-</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <td class="align-middle font-weight-bold text-success"><?php echo e($countH); ?></td>
                                <td class="align-middle font-weight-bold text-warning"><?php echo e($countS); ?></td>
                                <td class="align-middle font-weight-bold text-info"><?php echo e($countI); ?></td>
                                <td class="align-middle font-weight-bold text-danger"><?php echo e($countA); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-4 border-top">
            <?php echo e($pegawai->appends(request()->query())->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/rekapdata.blade.php ENDPATH**/ ?>