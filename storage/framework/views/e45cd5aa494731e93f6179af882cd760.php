<?php $__env->startSection('title', 'Login Admin | Rekayasa Web SI UNPAM'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .login-wrapper {
        min-height: 100vh;
        background: linear-gradient(rgba(27, 67, 50, 0.78), rgba(20, 51, 38, 0.85)),
                    url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }
    .login-card {
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary mb-1" style="color: #1b4332 !important;">Login</h3>
            <p class="text-muted small">Masuk untuk mengelola Data Koleksi Fashion</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Username</label>
                <input type="text" name="username" id="username" class="form-control form-control-lg fs-6 <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('username')); ?>" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" id="password" class="form-control form-control-lg fs-6 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg fs-6 fw-semibold" style="background-color: #0d6efd;">
                    Login
                </button>
            </div>

            <div class="text-center">
                <a href="<?php echo e(route('home')); ?>" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali ke Halaman Depan
                </a>
            </div>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted fw-medium">Rekayasa Web | SI UNPAM</small>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uasrekwebadrianfirdaus_251011701035\resources\views/auth/login.blade.php ENDPATH**/ ?>