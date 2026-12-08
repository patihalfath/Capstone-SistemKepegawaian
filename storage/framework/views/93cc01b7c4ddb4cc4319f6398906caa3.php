<?php $__env->startSection('konten-title', 'Edit Jabatan'); ?>


<?php $__env->startSection('konten-main'); ?>
    <style>
        .card-modern {
            border-radius: 20px !important;
            border: none;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05) !important;
        }

        /* PERBAIKAN HEADER: Pastikan warna teks PUTIH */
        .card-header-dark {
            background: linear-gradient(135deg, #800000 0%, #a50000 100%);
            padding: 20px 25px !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: none !important;
            color: #ffffff !important;
            /* Paksa warna putih */
        }

        .card-header-dark h4 {
            color: #ffffff !important;
            /* Paksa judul jadi putih */
            font-weight: 800 !important;
            margin: 0 !important;
            text-transform: none !important;
        }

        .card-body-custom {
            padding: 35px 40px !important;
            background: #fff;
        }

        /* FORM STYLING */
        .label-custom {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #444;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            display: block;
        }

        .custom-input {
            border-radius: 12px !important;
            background: #f8f9fb !important;
            border: 1.5px solid #edf2f9 !important;
            padding: 12px 15px !important;
            font-weight: 600;
            font-size: 14px;
            color: #2d3436;
            width: 100%;
        }

        .custom-input:focus {
            border-color: #800000 !important;
            background: white !important;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1) !important;
            outline: none;
        }

        /* BUTTONS */
        .btn-submit {
            background: #800000;
            color: white !important;
            border-radius: 12px;
            font-weight: 700;
            padding: 12px 30px;
            border: none;
        }

        .header-back {
            color: #ffffff !important;
            /* Putih */
            text-decoration: none !important;
            font-weight: 700;
            font-size: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            backdrop-filter: blur(4px);
        }
    </style>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <form action="<?php echo e(route('jabatan.update', $jabatan->id)); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('put'); ?>

                    <div class="card card-modern shadow">
                        
                        <div class="card-header card-header-dark">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-briefcase mr-3" style="font-size: 22px; color: white;"></i>
                                <h4 class="m-0">Edit Data Jabatan</h4>
                            </div>
                            <a href="<?php echo e(route('jabatan')); ?>" class="header-back">
                                <i class="fas fa-arrow-left mr-2"></i> KEMBALI
                            </a>
                        </div>

                        <div class="card-body card-body-custom">
                            <div class="row">
                                <div class="form-group col-12 mb-4">
                                    <label class="label-custom">Nama Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control custom-input"
                                        value="<?php echo e(old('jabatan', $jabatan->jabatan)); ?>" required>
                                </div>

                                <div class="form-group col-12 mb-0">
                                    <label class="label-custom">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control custom-input" rows="4" style="min-height: 120px;"><?php echo e(old('deskripsi', $jabatan->deskripsi)); ?></textarea>
                                </div>
                            </div>
                        </div>

                        
                        <div style="background-color: #fdfdfd; border-top: 2px solid #edf2f9; padding: 25px 40px;">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-submit shadow-sm">
                                    <i class="fas fa-save mr-2"></i> Update Jabatan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/pegawai/jabatan/edit.blade.php ENDPATH**/ ?>