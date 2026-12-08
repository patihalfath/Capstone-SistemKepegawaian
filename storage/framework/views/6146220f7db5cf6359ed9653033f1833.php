
<?php $__env->startSection('konten-title', 'Edit Profile'); ?>

<?php $__env->startSection('konten-main'); ?>
<div class="row">
    <div class="col-12 col-md-10 offset-md-1">
        <form action="<?php echo e(route('profile.update')); ?>" method="POST" enctype="multipart/form-data" id="formProfil">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            
            <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h4 style="color: #32325d; font-weight: 800; font-size: 1.25rem;">
                        <i class="fas fa-user-edit mr-2 text-primary"></i> Edit Profil Anda
                    </h4>
                </div>

                <div class="card-body px-4 pt-2">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" name="nama_pegawai" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->nama_pegawai); ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->telepon); ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">NIP</label>
                            <input type="text" name="nip" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->nip); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">NRP</label>
                            <input type="text" name="nrp" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->nrp); ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Pangkat</label>
                            <input type="text" name="pangkat" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->pangkat); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Golongan</label>
                            <input type="text" name="gol" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->gol); ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Jenis Kelamin</label>
                            <select name="gender" class="form-control" style="border-radius: 10px;">
                                <option value="1" <?php echo e($pegawai->gender == 1 ? 'selected' : ''); ?>>Laki-laki</option>
                                <option value="2" <?php echo e($pegawai->gender == 2 ? 'selected' : ''); ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" style="border-radius: 10px;" value="<?php echo e($pegawai->tgl_lahir); ?>">
                        </div>

                        <div class="form-group col-12">
                            <label class="font-weight-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" style="border-radius: 10px; min-height: 80px;"><?php echo e($pegawai->alamat); ?></textarea>
                        </div>

                        <div class="form-group col-12">
                            <label class="font-weight-bold">Foto Profil</label>
                            <input type="file" name="foto" class="form-control" style="border-radius: 10px; padding: 5px;">
                        </div>

                        <div class="form-group col-12 mt-2">
                            <label class="text-primary font-weight-bold mb-1">Tanda Tangan Digital Baru</label>
                            <div style="border: 2px dashed #ccc; border-radius: 12px; background: #f9f9f9; width: 100%; max-width: 450px; overflow: hidden;">
                                <canvas id="signature-pad" style="width: 100%; height: 200px; touch-action: none;"></canvas>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="clearBtn">
                                <i class="fas fa-eraser"></i> Bersihkan
                            </button>
                            <input type="hidden" name="tanda_tangan" id="signature64">
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top text-right">
                            <a href="<?php echo e(route('profile.index')); ?>" class="btn btn-light px-4 mr-2" style="border-radius: 10px; font-weight: 600;">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius: 10px; font-weight: 600;">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('signature-pad');
        const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgba(255, 255, 255, 0)' });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }
        window.addEventListener("resize", resizeCanvas);
        setTimeout(resizeCanvas, 100);

        document.getElementById('clearBtn').addEventListener('click', () => signaturePad.clear());

        document.getElementById('formProfil').addEventListener('submit', function(e) {
            if (!signaturePad.isEmpty()) {
                document.getElementById('signature64').value = canvas.toDataURL("image/png");
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/user/edit_profile.blade.php ENDPATH**/ ?>