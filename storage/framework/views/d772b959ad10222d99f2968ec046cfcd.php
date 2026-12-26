<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('auth.login')); ?> | <?php echo e(\App\Models\Setting::storeName()); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #14325c; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .box { background: #fff; padding: 2rem; border-radius: 0.6rem; width: 100%; max-width: 360px; }
        h1 { font-size: 1.25rem; margin-bottom: 1.25rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.25rem; }
        input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.35rem; }
        .btn { width: 100%; background: #f59e0b; color: #111; font-weight: 600; padding: 0.6rem; border: none; border-radius: 0.35rem; cursor: pointer; margin-top: 0.5rem; }
        .error { color: #dc2626; font-size: 0.85rem; margin-bottom: 0.75rem; }
    </style>
</head>
<body>
    <div class="box">
        <h1><?php echo e(\App\Models\Setting::storeName()); ?></h1>
        <?php if($errors->any()): ?>
            <div class="error"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>
        <form method="post" action="<?php echo e(route('admin.login.post')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label><?php echo e(__('auth.email')); ?></label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label><?php echo e(__('auth.password')); ?></label>
                <input type="password" name="password" required>
            </div>
            <label style="font-size:0.85rem;display:flex;align-items:center;gap:0.35rem;margin-bottom:0.75rem">
                <input type="checkbox" name="remember"> <?php echo e(__('auth.remember')); ?>

            </label>
            <button type="submit" class="btn"><?php echo e(__('auth.login')); ?></button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>