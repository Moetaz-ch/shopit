<?php $__env->startSection('title', __('ui.dashboard')); ?>
<?php $__env->startSection('content'); ?>
    <div class="stats">
        <?php $__currentLoopData = ['today_orders' => $todayOrders, 'today_revenue' => number_format($todayRevenue, 3), 'month_revenue' => number_format($monthRevenue, 3), 'pending_orders' => $pendingOrders, 'low_stock' => $lowStock]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="box"><?php echo e(__("ui.$k")); ?><strong><?php echo e($v); ?></strong></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="box"><h2><?php echo e(__('ui.recent_orders')); ?></h2><?php echo $__env->make('admin.orders.table', ['list' => $recentOrders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="two">
        <div class="box"><h2><?php echo e(__('ui.low_stock')); ?></h2>
            <table><?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><a href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e($p->name()); ?></a></td><td><?php echo e($p->stock); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td><?php echo e(__('ui.empty')); ?></td></tr><?php endif; ?></table>
        </div>
        <div class="box"><h2><?php echo e(__('ui.sales_14')); ?></h2>
            <table><tr><th><?php echo e(__('ui.date')); ?></th><th><?php echo e(__('ui.orders')); ?></th><th><?php echo e(__('ui.total')); ?></th></tr>
                <?php $__currentLoopData = $salesByDay; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($d->day); ?></td><td><?php echo e($d->count); ?></td><td><?php echo e(number_format($d->total, 3)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>