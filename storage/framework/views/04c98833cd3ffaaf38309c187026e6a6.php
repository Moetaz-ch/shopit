<?php $__env->startSection('title', __('ui.products')); ?>
<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('ui.products')); ?></h1>
    <?php echo $__env->make('components.filters', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <p class="meta" style="margin-bottom:1rem"><?php echo e(__('ui.results', ['count' => $products->total()])); ?></p>
    <div class="grid">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('components.product-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p><?php echo e(__('ui.no_products')); ?></p> <?php endif; ?>
    </div>
    <?php echo e($products->links('components.pager')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/product/index.blade.php ENDPATH**/ ?>