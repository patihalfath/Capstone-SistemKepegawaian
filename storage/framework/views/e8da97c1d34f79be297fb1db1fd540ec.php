<?php $__env->startSection('konten-title', 'Edit Pegawai'); ?>

<?php $__env->startSection('konten-main'); ?>
<style>
    /* CARD & HEADER - Disamakan dengan Data Pegawai */
    .card-modern {
        border-radius: 20px !important;
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .card-header-dark {
        background: linear-gradient(135deg, #800000 0%, #a50000 100%);
        padding: 15px 25px !important;
        min-height: 70px;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    }

    .custom-input {
        border-radius: 12px !important;
        background: #f8f9fb !important;
        border: 1.5px solid #edf2f9 !important;
        padding: 12px 15px !important;
        font-weight: 600;
        font-size: 14px;
        color: #2d3436;
        transition: all 0.2s;
    }

    .custom-input:focus {
        border-color: #800000 !important;
        background: white !important;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1) !important;
    }

    /* PREVIEW & SIGNATURE */
    .img-profile {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f1f4f8;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 15px;
    }

    .signature-box {
        background: #fdfdfd;
        border: 2px dashed #dee2e6;
        border-radius: 15px;
        height: 200px;
        width: 100%;
        position: relative;
    }

    /* BUTTONS */
    .btn-submit {
        background: #800000;
        color: white;
        border-radius: 12px;
        font-weight: 700;
        padding: 12px 30px;
        border: none;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: #a50000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
        color: white;
    }

    .header-back {
        color: white !important;
        text-decoration: none !important;
        font-weight: 700;
        font-size: 10px;
        background: rgba(255,255,255,0.12);
        padding: 6px 12px;
        border-radius: 5px;
        border: 0.5px solid rgba(255,255,255,0.15);
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(4px);
        letter-spacing: 0.3px;
    }

    .header-back:hover {
        background: rgba(255,255,255,0.2);
    }
</style>

<div class="row">
    <div class="col-12">
        <form action="<?php echo e(route('pegawai.update', $pegawai->id)); ?>" method="post" id="formEditPegawai" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('put'); ?>

            <div class="card card-modern shadow">
                
                <div class="card-header card-header-dark">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-edit mr-2" style="font-size: 20px; color:white;"></i>
                        <h4 style="color:white; font-weight:800; margin:0;">Edit Pegawai</h4>
                    </div>
                    <a href="<?php echo e(route('pegawai')); ?>" class="header-back">
                        <i class="fas fa-arrow-left mr-2" style="font-size: 9px;"></i> KEMBALI
                    </a>
                </div>

                <div class="card-body card-body-custom">
                    <div class="row">
                        
                        <div class="col-md-3 text-center mb-4">
                            <label class="label-custom d-block">Foto Profil</label>
                            <?php
                                $pathFoto = 'uploads/pegawai/' . $pegawai->foto;
                                $src = ($pegawai->foto && file_exists(public_path($pathFoto))) 
                                       ? asset($pathFoto) 
                                       : asset('assets/img/avatar/avatar-1.png');
                            ?>
                            <img src="<?php echo e($src); ?>" alt="Foto" class="img-profile" id="previewImage">
                            <div class="custom-file mt-2">
                                <input type="file" name="foto" class="custom-file-input" id="fotoInput" accept="image/*">
                                <label class="custom-file-label" for="fotoInput" style="border-radius: 10px;">Pilih File</label>
                            </div>
                        </div>

                        
                        <div class="col-md-9">
                            <div class="row">
                                <div class="form-group col-lg-12">
                                    <label class="label-custom">Nama Lengkap & Gelar</label>
                                    <input type="text" name="nama_pegawai" class="form-control custom-input"
                                        value="<?php echo e(old('nama_pegawai', $pegawai->nama_pegawai)); ?>" required>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label class="label-custom">NIP</label>
                                    <input type="text" name="nip" class="form-control custom-input"
                                        value="<?php echo e(old('nip', $pegawai->nip)); ?>">
                                </div>

                                <div class="form-group col-lg-6">
                                    <label class="label-custom">NRP</label>
                                    <input type="text" name="nrp" class="form-control custom-input"
                                        value="<?php echo e(old('nrp', $pegawai->nrp)); ?>">
                                </div>

                                <div class="form-group col-lg-4">
                                    <label class="label-custom">Pangkat</label>
                                    <input type="text" name="pangkat" class="form-control custom-input"
                                        value="<?php echo e(old('pangkat', $pegawai->pangkat)); ?>">
                                </div>

                                <div class="form-group col-lg-4">
                                    <label class="label-custom">Golongan</label>
                                    <input type="text" name="gol" class="form-control custom-input"
                                        value="<?php echo e(old('gol', $pegawai->gol)); ?>">
                                </div>

                                <div class="form-group col-lg-4">
                                    <label class="label-custom">Jabatan</label>
                                    <select name="jabatan" class="form-control custom-input" required>
                                        <?php $__currentLoopData = $jabatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($j->id); ?>" <?php echo e($pegawai->jabatan_id == $j->id ? 'selected' : ''); ?>>
                                                <?php echo e($j->jabatan); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label class="label-custom">Nomor Telepon/WA</label>
                                    <input type="text" name="telepon" class="form-control custom-input"
                                        value="<?php echo e(old('telepon', $pegawai->telepon)); ?>" required>
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Jenis Kelamin</label>
                                    <select name="gender" class="form-control custom-input" required>
                                        <option value="1" <?php echo e($pegawai->gender == 1 ? 'selected' : ''); ?>>Laki-laki</option>
                                        <option value="2" <?php echo e($pegawai->gender == 2 ? 'selected' : ''); ?>>Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir" class="form-control custom-input"
                                        value="<?php echo e(old('tgl_lahir', $pegawai->tgl_lahir)); ?>" required>
                                </div>

                                <div class="form-group col-12">
                                    <label class="label-custom">Alamat Domisili</label>
                                    <textarea name="alamat" class="form-control custom-input" rows="2"><?php echo e(old('alamat', $pegawai->alamat)); ?></textarea>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-12 mt-4">
                            <label class="label-custom">Tanda Tangan Digital (Gambar baru akan menggantikan yang lama)</label>
                            <div class="signature-box">
                                <canvas id="signature-pad" style="width:100%; height:100%; cursor: crosshair;"></canvas>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">*Gunakan mouse atau layar sentuh untuk tanda tangan</small>
                                <button type="button" id="clear-signature" class="btn btn-sm text-danger font-weight-bold p-0">
                                    <i class="fas fa-eraser"></i> HAPUS CORETAN
                                </button>
                            </div>
                            <input type="hidden" name="tanda_tangan" id="tanda_tangan_input">
                        </div>
                    </div>
                </div>

                
                <div style="background-color: #fdfdfd; border-top: 2px solid #edf2f9; padding: 25px 40px;">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save mr-2"></i> Update
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview Foto
    const fotoInput = document.getElementById('fotoInput');
    const previewImage = document.getElementById('previewImage');
    if(fotoInput) {
        fotoInput.onchange = evt => {
            const [file] = fotoInput.files;
            if (file) {
                previewImage.src = URL.createObjectURL(file);
                document.querySelector('.custom-file-label').innerHTML = file.name;
            }
        }
    }

    // Signature Pad logic
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgba(255,255,255,0)' });

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    document.getElementById('formEditPegawai').addEventListener('submit', function(e) {
        if (!signaturePad.isEmpty()) {
            // Logika trim canvas jika diperlukan atau langsung toDataURL
            document.getElementById('tanda_tangan_input').value = canvas.toDataURL("image/png");
        }
    });

    document.getElementById('clear-signature').addEventListener('click', () => signaturePad.clear());
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\kemhanyes\resources\views/admin/pegawai/edit.blade.php ENDPATH**/ ?>