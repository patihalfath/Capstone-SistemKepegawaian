<?php $__env->startSection('konten-title', 'Data Pegawai'); ?>

<?php $__env->startSection('konten-main'); ?>
    <style>
        /* Styling Card Modern & Tebal */
        .card-modern {
            border-radius: 20px !important;
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
        }


        .card-header-dark {
            background: linear-gradient(135deg, #800000 0%, #a50000 100%);
            padding: 20px 25px !important;
        }

        /* Styling Tabel */
        .table-modern {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background-color: #f1f4f8;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #444;
            padding: 18px !important;
            border-bottom: 3px solid #dee2e6 !important;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: #f8f9ff !important;
            transform: scale(1.002);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .table-modern tbody td {
            vertical-align: middle !important;
            padding: 18px !important;
            border-bottom: 1px solid #edf2f9 !important;
            color: #2d3436;
            font-weight: 500;
        }

        /* Badge & Info Styling */
        .info-label {
            display: inline-flex;
            align-items: center;
            font-size: 11px;
            background: #f0f2f5;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #e1e4e8;
        }

        /* Action Buttons */
        .btn-action-custom {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px !important;
            border: none;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-edit-bold {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%) !important;
            color: white !important;
        }

        .btn-delete-bold {
            background: linear-gradient(135deg, #810202 0%, #5a0000 100%) !important;
            color: white !important;
        }

        .btn-action-custom:hover {
            transform: translateY(-4px) rotate(5deg);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .card-footer-custom {
            background-color: #fdfdfd !important;
            border-top: 2px solid #edf2f9 !important;
            padding: 25px !important;
            display: flex;
            justify-content: flex-end;
        }

        .btn-save {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 10px;

            /* Full di mobile */
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern shadow">
                <div class="card-header card-header-dark d-flex justify-content-between align-items-center"
                    style="padding: 15px 25px !important; min-height: 70px;"> 
                    <div class="d-flex align-items-center">
                        <i class="fas fa-users mr-2" style="font-size: 20px; color:white;"></i>
                        <h4 style="color:white; font-weight:800; margin:0;">
                            List Pegawai : <?php echo e(count($pegawai)); ?>

                        </h4>
                    </div>

                    <a href="<?php echo e(route('pegawai.tambah')); ?>" class="btn-tambah-custom">
                        <i class="fas fa-plus"></i>
                        TAMBAH PEGAWAI
                    </a>

                </div>
                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th style="width: 45%;">Profil Personil</th>
                                    <th class="text-center">Jabatan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-center" style="font-weight: 800; color: #6c757d; font-size: 16px;">
                                            <?php echo e($no + 1); ?>

                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3 position-relative">
                                                    <?php
                                                        $pathFoto = 'uploads/pegawai/' . $data->foto;
                                                        $tampilkanFoto =
                                                            $data->foto && file_exists(public_path($pathFoto))
                                                                ? asset($pathFoto)
                                                                : asset('assets/img/avatar/avatar-1.png');
                                                    ?>
                                                    <img alt="Foto" src="<?php echo e($tampilkanFoto); ?>" class="rounded-circle"
                                                        width="65" height="65"
                                                        style="object-fit: cover;  ring: 2px solid #eee;">
                                                </div>
                                                <div>
                                                    <div
                                                        style="font-size: 17px; font-weight: 800; color: #1e272e; margin-bottom: 8px; line-height: 1.2;">
                                                        <?php echo e($data->nama_pegawai); ?>

                                                    </div>
                                                    <div style="margin-top: 6px;">
                                                        <div
                                                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; width: 100%;">

                                                            
                                                            <div class="d-flex flex-column" style="gap: 4px;">
                                                                <?php if($data->nip): ?>
                                                                    <div
                                                                        style="display: flex; align-items: center; font-size: 12px;">
                                                                        <i class="fas fa-id-card text-info mr-2"
                                                                            style="width: 16px;"></i>
                                                                        <span
                                                                            style="width: 35px; font-weight: 700; color: #008294;">NIP</span>
                                                                        <span class="mr-1">:</span>
                                                                        <b><?php echo e($data->nip); ?></b>
                                                                    </div>
                                                                <?php endif; ?>

                                                                <?php if($data->pangkat): ?>
                                                                    <div
                                                                        style="display: flex; align-items: center; font-size: 12px;">
                                                                        <i class="fas fa-award text-primary mr-2"
                                                                            style="width: 16px;"></i>
                                                                        <span
                                                                            style="width: 35px; font-weight: 700; color: #007bff;">PKT</span>
                                                                        <span class="mr-1">:</span>
                                                                        <b><?php echo e($data->pangkat); ?></b>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            
                                                            <div class="d-flex flex-column" style="gap: 4px;">
                                                                <?php if($data->nrp): ?>
                                                                    <div
                                                                        style="display: flex; align-items: center; font-size: 12px;">
                                                                        <i class="fas fa-id-badge text-success mr-2"
                                                                            style="width: 16px;"></i>
                                                                        <span
                                                                            style="width: 35px; font-weight: 700; color: #28a745;">NRP</span>
                                                                        <span class="mr-1">:</span>
                                                                        <b><?php echo e($data->nrp); ?></b>
                                                                    </div>
                                                                <?php endif; ?>

                                                                <?php if($data->gol): ?>
                                                                    <div
                                                                        style="display: flex; align-items: center; font-size: 12px;">
                                                                        <i class="fas fa-layer-group text-warning mr-2"
                                                                            style="width: 16px;"></i>
                                                                        <span
                                                                            style="width: 35px; font-weight: 700; color: #f39c12;">GOL</span>
                                                                        <span class="mr-1">:</span>
                                                                        <b><?php echo e($data->gol); ?></b>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge"
                                                style="padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 13px; background: linear-gradient(135deg, #810202, #5a0000); color: #fff;">
                                                <?php echo e($data->jabatan->jabatan ?? 'Pegawai'); ?>

                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <a href="<?php echo e(route('pegawai.edit', $data->id)); ?>"
                                                    class="btn-action-custom btn-edit-bold mr-2" title="Edit Data">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <form action="<?php echo e(route('pegawai.delete', $data->id)); ?>" method="post"
                                                    class="m-0">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('delete'); ?>
                                                    <button type="submit" class="btn-action-custom btn-delete-bold"
                                                        title="Hapus Data">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/pegawai/pegawai.blade.php ENDPATH**/ ?>