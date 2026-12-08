<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/img/logo.png')); ?>">
    <?php echo $__env->make('layout/_partials/head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom-batekhan.css')); ?>">
    <script>let FF_FOUC_FIX;</script>
</head>

<body>
    <div id="app">
        <div class="main-wrapper">

            <?php if(auth()->guard()->guest()): ?>
                <?php echo $__env->yieldContent('auth'); ?>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                
                <?php echo $__env->make('layout/_partials/topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                
                <?php echo $__env->make('layout/_partials/sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                
                <div class="main-content">
                    <section class="section">
                        <?php echo $__env->yieldContent('konten-header'); ?>
                        <div class="section-body">
                            <?php echo $__env->yieldContent('konten-main'); ?>
                        </div>
                    </section>
                </div>

                <footer class="main-footer">
                    <div class="footer-left" style="display:flex;align-items:center;gap:6px;">
                        <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="" style="height:20px;opacity:0.6;"
                             onerror="this.style.display='none'">
                        &copy; <?php echo e(date('Y')); ?> Kementerian Pertahanan RI &mdash; Batekhan v2.0
                    </div>
                    <div class="footer-right"></div>
                </footer>
            <?php endif; ?>

        </div>
    </div>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('/library/popper.js/dist/umd/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/library/bootstrap/dist/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('/library/jquery.nicescroll/dist/jquery.nicescroll.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/stisla.js')); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('assets/js/scripts.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/custom.js')); ?>"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: { popup: 'rounded-xl' },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        <?php if(session('success')): ?>
            Toast.fire({
                icon: 'success',
                title: "<?php echo e(session('success')); ?>",
                background: '#f0fff4',
                color: '#1a5c2a',
                iconColor: '#2e7d32',
            });
        <?php endif; ?>

        <?php if(session('error')): ?>
            Toast.fire({
                icon: 'error',
                title: "<?php echo e(session('error')); ?>",
                background: '#fff0f0',
                color: '#810202',
                iconColor: '#810202',
            });
        <?php endif; ?>

        <?php if(session('gagal')): ?>
            Toast.fire({
                icon: 'warning',
                title: "<?php echo e(session('gagal')); ?>",
                background: '#fffbf0',
                color: '#7c5b0a',
                iconColor: '#C9A84C',
            });
        <?php endif; ?>
    });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Laragon\www\kemhan_share\resources\views/layout/app.blade.php ENDPATH**/ ?>