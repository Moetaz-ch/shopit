<?php $__env->startSection('title', __('ui.orders')); ?>
<?php $__env->startSection('content'); ?>
    <form class="box row">
        <input name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('ui.search_orders')); ?>">
        <select name="status">
            <option value=""><?php echo e(__('ui.all_statuses')); ?></option>
            <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(__("ui.status_$s")); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn"><?php echo e(__('ui.filter')); ?></button>
    </form>
    <div class="box"><?php echo $__env->make('admin.orders.table', ['list' => $orders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <?php echo e($orders->links('components.pager')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>