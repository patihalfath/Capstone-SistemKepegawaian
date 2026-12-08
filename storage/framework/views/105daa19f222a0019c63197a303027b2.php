<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


<?php $__env->startSection('konten-title', 'Register'); ?>

<?php $__env->startSection('auth'); ?>
    
    <img src="<?php echo e(asset('assets/img/bg.jpeg')); ?>" class="position-fixed w-100 h-100"
        style="object-fit: cover; z-index: -1; top: 0; left: 0;" alt="Background">

    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
        <div style="width: 100%; max-width: 600px; padding: 20px; margin: auto;">

            <div
                style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 25px; padding: 40px; color: #1a252f; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); text-align: center;">

                
                <div style="margin-bottom: 30px;">
                    <img src="<?php echo e(asset('assets/img/logo.png')); ?>"
                        style="width: 90px; height: auto; display: block; margin: 0 auto 15px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));"
                        alt="Logo Kemhan">
                    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Batekhan Kemhan</h1>
                    <p style="font-weight: 600; opacity: 0.8; margin-top: 5px;">Lengkapi Data Personil</p>
                </div>

                
                <?php if($errors->any()): ?>
                    <div
                        style="background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: #721c24; padding: 12px; border-radius: 10px; margin-bottom: 25px; text-align: left; font-size: 0.85rem;">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('register.post')); ?>" method="post" id="formRegister">
                    <?php echo csrf_field(); ?>

                    <div class="row" style="text-align: left; row-gap: 30px;">

                        
                        <div class="col-md-12">
                            <div class="form-group-custom">
                                <input type="text" name="name" placeholder="Nama Lengkap Sesuai Dokumen"
                                    value="<?php echo e(old('name')); ?>" required>
                                <i class="fas fa-user"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="text" name="nip" placeholder="NIP (Kosongkan jika tidak ada)"
                                    value="<?php echo e(old('nip')); ?>">
                                <i class="fas fa-id-card"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="text" name="nrp" placeholder="NRP (Kosongkan jika tidak ada)"
                                    value="<?php echo e(old('nrp')); ?>">
                                <i class="fas fa-id-badge"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="text" name="pangkat" placeholder="Pangkat (Opsional)"
                                    value="<?php echo e(old('pangkat')); ?>">
                                <i class="fas fa-award"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="text" name="gol" placeholder="Golongan (Opsional)"
                                    value="<?php echo e(old('gol')); ?>">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="date" name="tgl_lahir" value="<?php echo e(old('tgl_lahir')); ?>" required>
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <select name="gender" required>
                                    <option value="" disabled selected>Gender</option>
                                    <option value="1" <?php echo e(old('gender') == '1' ? 'selected' : ''); ?>>Laki-laki</option>
                                    <option value="2" <?php echo e(old('gender') == '2' ? 'selected' : ''); ?>>Perempuan</option>
                                </select>
                                <i class="fas fa-venus-mars"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="email" name="email" placeholder="Email" value="<?php echo e(old('email')); ?>"
                                    required>
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <input type="text" name="telepon" placeholder="Nomor Telepon/WA"
                                    value="<?php echo e(old('telepon')); ?>" required>
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-12">
                            <div class="form-group-custom">
                                <input type="text" name="alamat" placeholder="Alamat Lengkap"
                                    value="<?php echo e(old('alamat')); ?>" required>
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-12">
                            <div class="form-group-custom">
                                <input type="password" name="password" placeholder="Password Akun" required>
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        </div>

                        
                        <div class="col-md-12 mt-3">
                            <label style="font-weight: 700; color: #1a252f; margin-bottom: 10px; display: block;">Tanda
                                Tangan Digital:</label>
                            <div
                                style="background: rgba(255,255,255,0.5); border: 2px dashed #1a252f; border-radius: 15px; position: relative; overflow: hidden;">
                                <canvas id="signature-pad"
                                    style="width: 100%; height: 200px; cursor: crosshair;"></canvas>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <small style="color: #1a252f; font-weight: 600;">*Gunakan mouse atau jari Anda</small>
                                <button type="button" id="clear-signature" class="btn btn-sm btn-danger"
                                    style="border-radius: 8px;">Hapus</button>
                            </div>
                            <input type="hidden" name="tanda_tangan" id="tanda_tangan_input">
                        </div>
                    </div>

                    <button type="submit"
                        style="background-color: #1a252f; color: white; font-weight: 800; border-radius: 12px; padding: 15px; border: none; width: 100%; font-size: 1rem; text-transform: uppercase; cursor: pointer; margin-top: 40px; box-shadow: 0 6px 20px rgba(26,37,47,0.4);">
                        Daftar Sekarang
                    </button>
                    <div style="margin-top: 25px; font-size: 0.85rem;">
                        Belum punya akun?
                        <a href="<?php echo e(route('register')); ?>" style="color: #1a252f; font-weight: 800; text-decoration: none; border-bottom: 2px solid #1a252f;">Daftar Sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .form-group-custom {
            position: relative;
            border-bottom: 2px solid #1a252f;
            padding-bottom: 5px;
        }

        .form-group-custom input,
        .form-group-custom select,
        .form-group-custom textarea {
            width: 100%;
            padding: 8px 35px 5px 0;
            background: transparent;
            border: none;
            outline: none;
            font-size: 1rem;
            color: #1a252f;
        }

        .form-group-custom i {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            color: #1a252f;
            font-size: 0.9rem;
            pointer-events: none;
        }

        ::placeholder {
            color: #1a252f;
            opacity: 0.7;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0;
            color: transparent;
            cursor: pointer;
            height: auto;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: auto;
        }

        select {
            appearance: none;
            -moz-appearance: none;
            -webkit-appearance: none;
        }
    </style>

    
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('signature-pad');
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)'
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        // 🔥 FUNGSI BARU: Auto Crop / Trim Ruang Kosong
        function trimCanvas(canvas) {
            const ctx = canvas.getContext('2d');
            const copy = document.createElement('canvas').getContext('2d');
            const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const l = pixels.data.length;
            let i, bound = { top: null, left: null, right: null, bottom: null };

            // Cari koordinat pixel yang ada isinya
            for (i = 0; i < l; i += 4) {
                if (pixels.data[i + 3] !== 0) {
                    const x = (i / 4) % canvas.width;
                    const y = ~~((i / 4) / canvas.width);

                    if (bound.top === null) bound.top = y;
                    if (bound.left === null) bound.left = x;
                    else if (x < bound.left) bound.left = x;
                    if (bound.right === null) bound.right = x;
                    else if (x > bound.right) bound.right = x;
                    if (bound.bottom === null || y > bound.bottom) bound.bottom = y;
                }
            }

            if (bound.top === null) return null; // Canvas kosong

            // Hitung ukuran baru
            const trimHeight = bound.bottom - bound.top + 1;
            const trimWidth = bound.right - bound.left + 1;
            const trimmed = ctx.getImageData(bound.left, bound.top, trimWidth, trimHeight);

            copy.canvas.width = trimWidth;
            copy.canvas.height = trimHeight;
            copy.putImageData(trimmed, 0, 0);

            return copy.canvas.toDataURL("image/png");
        }

        const form = document.getElementById('formRegister');
        form.addEventListener('submit', function(e) {
            if (signaturePad.isEmpty()) {
                alert("Harap isi tanda tangan digital Anda.");
                e.preventDefault();
            } else {
                // 🔥 Ambil hasil yang sudah di-crop
                const croppedDataUrl = trimCanvas(canvas);
                if (croppedDataUrl) {
                    document.getElementById('tanda_tangan_input').value = croppedDataUrl;
                }
            }
        });

        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laragon\www\kemhan_share\resources\views/auth/register.blade.php ENDPATH**/ ?>