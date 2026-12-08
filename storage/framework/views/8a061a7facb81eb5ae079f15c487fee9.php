
<?php $__env->startSection('konten-title', 'Profile'); ?>

<?php $__env->startSection('konten-main'); ?>
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card profile-widget shadow-sm border-0 overflow-hidden mt-2 position-relative">

                
                <div class="action-top">
                    <a href="<?php echo e(url()->previous()); ?>" class="btn-action-back">
                        <i class="fas fa-arrow-left mr-1"></i> 
                        <span>Kembali</span>
                    </a>

                    <a href="<?php echo e(route('profile.edit')); ?>" class="btn-action-edit">
                        <i class="fas fa-edit mr-1"></i>
                        <span class="d-none d-sm-inline">Edit</span>
                    </a>
                </div>

                
                <div class="profile-header-new">
                    
                    <div class="profile-cover"></div>
                    <div class="profile-user-info text-center">
                        <?php
                            $userPhoto = asset('assets/img/avatar/avatar-1.png');
                            if ($pegawai && $pegawai->foto) {
                                $userPhoto = asset('uploads/pegawai/' . $pegawai->foto);
                            }
                        ?>

                        <div class="avatar-wrapper">
                            <img alt="image" src="<?php echo e($userPhoto); ?>" class="avatar-img-new">
                            <div class="badge-status <?php echo e($user->type == 'admin' ? 'bg-primary' : 'bg-success'); ?>">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>

                        <h3 class="mt-3 font-weight-bold mb-0 text-dark"><?php echo e($pegawai?->nama_pegawai ?? $user->name); ?></h3>
                        <p class="text-muted small mb-3"><?php echo e($user->email); ?></p>

                        <div class="d-flex justify-content-center">
                            <div class="header-badge mr-2">
                                <span class="badge badge-primary px-3 py-2 badge-pill shadow-sm">
                                    <i class="fas fa-user-shield mr-1"></i> <?php echo e(strtoupper($user->type)); ?>

                                </span>
                            </div>
                            <div class="header-badge">
                                <span class="badge badge-light px-3 py-2 badge-pill border shadow-sm">
                                    <i class="fas fa-briefcase mr-1 text-primary"></i> 
                                    <?php if(auth()->user()?->type == 'admin'): ?> Administrator <?php else: ?> <?php echo e($pegawai?->jabatan?->jabatan ?? 'PEGAWAI'); ?> <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-lg-5">
                    <div class="row">
                        
                        <div class="col-12 mb-4">
                            <h6 class="text-uppercase font-weight-bold text-primary mb-3" style="letter-spacing: 1px;">
                                <i class="fas fa-id-card-alt mr-2"></i> Identitas Kepegawaian
                            </h6>
                            <div class="row no-gutters">
                                <div class="col-6 col-md-3 p-2">
                                    <div class="card-stat bg-light-blue h-100">
                                        <span class="stat-tag text-primary">NIP</span>
                                        <div class="stat-text text-dark"><?php echo e($pegawai?->nip ?? '-'); ?></div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 p-2">
                                    <div class="card-stat bg-light-yellow h-100">
                                        <span class="stat-tag text-warning">NRP</span>
                                        <div class="stat-text text-dark"><?php echo e($pegawai?->nrp ?? '-'); ?></div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 p-2">
                                    <div class="card-stat bg-light-info h-100">
                                        <span class="stat-tag text-info">PANGKAT</span>
                                        <div class="stat-text text-dark text-uppercase"><?php echo e($pegawai?->pangkat ?? '-'); ?></div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 p-2">
                                    <div class="card-stat bg-light-danger h-100">
                                        <span class="stat-tag text-danger">GOLONGAN</span>
                                        <div class="stat-text text-dark"><?php echo e($pegawai?->gol ?? '-'); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-md-7 border-right-dashed">
                            <h6 class="text-uppercase font-weight-bold text-primary mb-4" style="letter-spacing: 1px;">
                                <i class="fas fa-user-circle mr-2"></i> Informasi Pribadi
                            </h6>
                            <div class="row">
                                <div class="col-sm-6 mb-4">
                                    <label class="info-label-new">No. Telepon</label>
                                    <div class="info-val-new"><i class="fas fa-phone-alt mr-2 text-muted"></i> <?php echo e($pegawai?->telepon ?? '-'); ?></div>
                                </div>
                                <div class="col-sm-6 mb-4">
                                    <label class="info-label-new">Jenis Kelamin</label>
                                    <div class="info-val-new">
                                        <i class="fas fa-venus-mars mr-2 text-muted"></i>
                                        <?php echo e($pegawai?->gender == 1 ? 'Laki-laki' : ($pegawai?->gender == 2 ? 'Perempuan' : '-')); ?>

                                    </div>
                                </div>
                                <div class="col-sm-12 mb-4">
                                    <label class="info-label-new">Tanggal Lahir</label>
                                    <div class="info-val-new"><i class="fas fa-calendar-alt mr-2 text-muted"></i> <?php echo e($pegawai && $pegawai->tgl_lahir ? \Carbon\Carbon::parse($pegawai->tgl_lahir)->translatedFormat('d F Y') : '-'); ?></div>
                                </div>
                                <div class="col-sm-12 mb-4">
                                    <label class="info-label-new">Alamat Lengkap</label>
                                    <div class="info-val-new address-text text-capitalize"><i class="fas fa-map-marker-alt mr-2 text-muted"></i> <?php echo e($pegawai?->alamat ?? '-'); ?></div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-md-5 pl-lg-4 text-center">
                            <h6 class="text-uppercase font-weight-bold text-primary mb-4 text-left" style="letter-spacing: 1px;">
                                <i class="fas fa-pen-nib mr-2"></i> E-Signature
                            </h6>
                            <div class="ttd-box">
                                <?php if($pegawai && $pegawai->tanda_tangan): ?>
                                    <?php $isBase64 = strpos($pegawai->tanda_tangan, 'data:image/') === 0; ?>
                                    <img src="<?php echo e($isBase64 ? $pegawai->tanda_tangan : asset('uploads/pegawai/' . $pegawai->tanda_tangan)); ?>" class="img-fluid ttd-display">
                                <?php else: ?>
                                    <div class="ttd-placeholder">
                                        <i class="fas fa-signature fa-3x mb-2"></i>
                                        <p class="small m-0">Tanda tangan belum diunggah</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* ACTION BUTTON */
        .action-top {
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            display: flex;
            justify-content: space-between;
            z-index: 10;
        }

        .btn-action-back,
        .btn-action-edit {
            background: rgba(255,255,255,0.2);
            color: #fff;
            border: none;
            backdrop-filter: blur(8px);
            border-radius: 30px;
            padding: 6px 14px;
            font-size: 13px;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }

        .btn-action-back:hover,
        .btn-action-edit:hover {
            background: rgba(255,255,255,0.35);
            color: #fff;
            text-decoration: none;
        }

        /* HEADER */
        .profile-header-new {
            background: #fff;
            position: relative;
            padding-bottom: 30px;
        }

        .profile-cover {
            height: 120px;
            background: linear-gradient(135deg, #810202 0%, #c0392b 100%);
            border-radius: 0 0 50% 50% / 0 0 20% 20%;
        }

        .profile-user-info {
            margin-top: -60px;
            position: relative;
            z-index: 2;
        }

        .avatar-wrapper {
            position: relative;
            display: inline-block;
        }

        .avatar-img-new {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .badge-status {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 4px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
        }

        .card-stat {
            padding: 15px;
            border-radius: 15px;
        }

        .ttd-box {
            background: #fafbfe;
            border: 2px dashed #e4e6fc;
            border-radius: 20px;
            padding: 20px;
            min-height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .action-top {
                top: 10px;
            }
        }
.card-stat {
            padding: 15px; border-radius: 15px; border: 1px solid rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .bg-light-blue { background: #f0f7ff; }
        .bg-light-yellow { background: #fffdf0; }
        .bg-light-info { background: #f0faff; }
        .bg-light-danger { background: #fff5f5; }
        
        .stat-tag { font-size: 9px; font-weight: 800; display: block; margin-bottom: 2px; }
        .stat-text { font-size: 14px; font-weight: 700; letter-spacing: 0.5px; }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/user/profile.blade.php ENDPATH**/ ?>