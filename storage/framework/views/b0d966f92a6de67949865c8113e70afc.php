<?php $__env->startSection('title', __('ui.track')); ?>
<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('ui.track')); ?></h1>
    <form action="<?php echo e(route('order.track.search')); ?>" method="post" class="box" style="max-width:480px">
        <?php echo csrf_field(); ?>
        <div class="row"><div><label for="on"><?php echo e(__('messages.order_number')); ?></label><input id="on" name="order_number" required value="<?php echo e(request('order_number')); ?>" placeholder="SH-20260101-0001"></div></div>
        <div class="row"><div><label for="ph"><?php echo e(__('ui.phone')); ?></label><input id="ph" type="tel" name="phone" required value="<?php echo e(request('phone')); ?>"></div></div>
        <button class="btn"><?php echo e(__('ui.track')); ?></button>
    </form>
    <?php if(isset($searched)): ?>
        <?php if($order): ?>
            <div class="box" style="margin-top:1.5rem">
                <h2><?php echo e($order->order_number); ?>: <?php echo e($order->statusLabel()); ?></h2>
                <?php echo $__env->make('components.steps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <table>
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($item->product_name); ?> × <?php echo e($item->quantity); ?></td><td><?php echo e(number_format($item->line_total, 3)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr><th><?php echo e(__('ui.total')); ?></th><td><strong><?php echo e(number_format($order->total, 3)); ?> د.ت</strong></td></tr>
                    <tr><th><?php echo e(__('ui.date')); ?></th><td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td></tr>
                </table>
            </div>
        <?php else: ?>
            <div class="alert err" style="margin-top:1rem"><?php echo e(__('ui.not_found')); ?></div>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/order/track.blade.php ENDPATH**/ ?>