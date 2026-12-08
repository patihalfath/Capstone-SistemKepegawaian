
<?php $__env->startSection('konten-title', 'Jadwal'); ?>

<?php $__env->startSection('konten-main'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* Card & Header Styling - Identik dengan Edit Pegawai */
    .card-modern {
        border-radius: 20px !important;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important;
    }

    .card-header-dark {
        background: linear-gradient(135deg, #800000 0%, #a50000 100%);
        padding: 20px 25px !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: none !important;
        color: #ffffff !important;
    }

    .card-header-dark h4 {
        color: #ffffff !important;
        font-weight: 800 !important;
        margin: 0 !important;
        font-size: 18px;
    }

    .card-body-custom {
        padding: 30px 40px !important;
        background: #fff;
    }

    /* List Item Styling */
    .jam-kerja-row {
        background: #f8f9fb;
        border-radius: 15px;
        padding: 18px 25px;
        margin-bottom: 15px;
        border: 1.5px solid #edf2f9;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .jam-kerja-row:hover {
        background: white;
        border-color: #800000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .hari-label {
        flex: 1;
        font-weight: 800;
        color: #2d3436;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
    }

    .hari-icon {
        width: 35px;
        height: 35px;
        background: rgba(128, 0, 0, 0.1);
        color: #800000;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    /* Input Styling */
    .input-group-jam {
        display: flex;
        gap: 20px;
        flex: 2;
    }

    .input-wrapper {
        width: 100%;
    }

    .label-custom {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
        display: block;
    }

    .custom-input {
        border-radius: 10px !important;
        background: white !important;
        border: 1.5px solid #e2e8f0 !important;
        padding: 10px 15px !important;
        font-weight: 600;
        font-size: 14px;
        color: #2d3436;
        transition: all 0.2s;
        width: 100%;
    }

    .custom-input:focus {
        border-color: #800000 !important;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1) !important;
        outline: none;
    }

    /* Save Button */
    .btn-submit {
        background: #800000;
        color: white !important;
        border-radius: 12px;
        font-weight: 700;
        padding: 14px 40px;
        border: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2);
    }

    .btn-submit:hover {
        background: #a50000;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(128, 0, 0, 0.3);
    }

    @media (max-width: 768px) {
        .jam-kerja-row { flex-direction: column; align-items: flex-start; }
        .input-group-jam { width: 100%; margin-top: 15px; }
        .btn-submit { width: 100%; }
    }
</style>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <form action="<?php echo e(route('admin.jamkerja.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="card card-modern shadow">
                    
                    <div class="card-header card-header-dark">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock mr-2" style="font-size: 22px;"></i>
                            <h4>Jadwal Presensi</h4>
                        </div>
                    </div>

                    <div class="card-body card-body-custom">
                        <?php $hariArr = ['Senin','Selasa','Rabu','Kamis','Jumat']; ?>

                        <?php $__currentLoopData = $hariArr; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php 
                                $data = $semuaJam->firstWhere('hari', $h); 
                                // Cek jika hari Kamis, maka nilai dikosongkan
                                $valMasuk = ($h == 'Kamis') ? '' : ($data->jam_masuk ?? '');
                                $valKeluar = ($h == 'Kamis') ? '' : ($data->jam_keluar ?? '');
                            ?>

                            <div class="jam-kerja-row">
                                <div class="hari-label">
                                    <div class="hari-icon">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <?php echo e($h); ?>

                                </div>

                                <div class="input-group-jam">
                                    <div class="input-wrapper">
                                        <label class="label-custom">Jam Masuk</label>
                                        <input type="time" name="masuk[<?php echo e($h); ?>]" 
                                            value="<?php echo e($valMasuk); ?>"
                                            class="form-control custom-input">
                                    </div>

                                    <div class="input-wrapper">
                                        <label class="label-custom">Jam Keluar</label>
                                        <input type="time" name="keluar[<?php echo e($h); ?>]" 
                                            value="<?php echo e($valKeluar); ?>"
                                            class="form-control custom-input">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <div style="background-color: #fdfdfd; border-top: 2px solid #edf2f9; padding: 25px 40px;">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan Jadwal
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/admin/jamkerja/jamkerja.blade.php ENDPATH**/ ?>