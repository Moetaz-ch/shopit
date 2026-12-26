<table>
    <tr><?php $__currentLoopData = ['order', 'first_name', 'last_name', 'phone', 'location', 'items', 'total', 'status', 'date']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e(__("ui.$h")); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th></th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td dir="ltr"><?php echo e($order->order_number); ?></td>
            <td><?php echo e($order->first_name ?: $order->customer_name); ?></td>
            <td><?php echo e($order->last_name); ?></td>
            <td dir="ltr"><a href="tel:<?php echo e($order->customer_phone); ?>"><?php echo e($order->customer_phone); ?></a></td>
            <td><?php echo e($order->governorate?->name()); ?><br><span class="meta"><?php echo e($order->city); ?></span></td>
            <td><?php echo e($order->items->sum('quantity')); ?></td>
            <td><?php echo e(number_format($order->total, 3)); ?></td>
            <td><span class="badge badge-<?php echo e($order->status); ?>"><?php echo e($order->statusLabel()); ?></span></td>
            <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
            <td><a class="btn sm" href="<?php echo e(route('admin.orders.show', $order)); ?>"><?php echo e(__('ui.view')); ?></a></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10"><?php echo e(__('ui.empty')); ?></td></tr>
    <?php endif; ?>
</table>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/orders/table.blade.php ENDPATH**/ ?>