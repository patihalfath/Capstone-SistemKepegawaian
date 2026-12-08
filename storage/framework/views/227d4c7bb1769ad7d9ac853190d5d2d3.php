<?php $__env->startSection('konten-title', 'Data Jabatan'); ?>

<?php $__env->startSection('konten-main'); ?>
    <style>
        .card-modern {
            border-radius: 20px !important;
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-header-dark {
            background: linear-gradient(135deg, #810202 0%, #5a0000 100%);
            padding: 20px 25px !important;
        }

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
            color: #334155;
            padding: 18px !important;
            border-bottom: 3px solid #dee2e6 !important;
        }

        .table-modern tbody tr:hover {
            background-color: #fff0f0 !important;
            transform: scale(1.002);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .table-modern tbody td {
            vertical-align: middle !important;
            padding: 18px !important;
            border-bottom: 1px solid #edf2f9 !important;
            color: #1a252f;
            font-weight: 500;
        }

        .btn-action-custom {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px !important;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Gold → Edit */
        .btn-edit-bold {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%) !important;
            color: white !important;
        }

        /* Maroon → Hapus */
        .btn-delete-bold {
            background: linear-gradient(135deg, #810202 0%, #5a0000 100%) !important;
            color: white !important;
        }

        .btn-action-custom:hover {
            transform: translateY(-4px) rotate(5deg);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-modern shadow">

                
                <div class="card-header card-header-dark d-flex justify-content-between align-items-center"
                    style="padding: 15px 25px !important; min-height: 70px;"> 
                    <div class="d-flex align-items-center">
                        <i class="fas fa-id-badge mr-2" style="font-size: 20px; color:white;"></i>
                        <h4 style="color:white; font-weight:800; margin:0;">
                            List Jabatan : <?php echo e(count($jabatan)); ?>

                        </h4>
                    </div>

                    <a href="<?php echo e(route('jabatan.tambah')); ?>" class="btn-tambah-custom">
                        <i class="fas fa-plus"></i>
                        TAMBAH JABATAN
                    </a>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama Jabatan</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $jabatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-center" style="font-weight:800; color:#6c757d;">
                                            <?php echo e($no + 1); ?>

                                        </td>

                                        <td style="font-weight:700;">
                                            <?php echo e($data->jabatan); ?>

                                        </td>

                                        <td>
                                            <?php echo e($data->deskripsi ?? '-'); ?>

                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">

                                                
                                                <a href="<?php echo e(route('jabatan.edit', $data->id)); ?>"
                                                    class="btn-action-custom btn-edit-bold mr-2">
                                                    <i class="fas fa-pen"></i>
                                                </a>

                                                
                                                <form action="<?php echo e(route('jabatan.delete', $data->id)); ?>" method="post"
                                                    onsubmit="return confirm('Hapus data?')">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('delete'); ?>
                                                    <button class="btn-action-custom btn-delete-bold">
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

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/pegawai/jabatan/jabatan.blade.php ENDPATH**/ ?>