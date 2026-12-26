<?php $__env->startSection('title', __('ui.panier')); ?>
<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('ui.panier')); ?></h1>
    <?php if(empty($items)): ?>
        <p><?php echo e(__('ui.panier_empty')); ?></p>
        <a href="<?php echo e(route('products.index')); ?>" class="btn" style="margin-top:1rem"><?php echo e(__('ui.continue')); ?></a>
    <?php else: ?>
        <div class="box" style="overflow:auto">
            <table>
                <tr><th><?php echo e(__('ui.product')); ?></th><th><?php echo e(__('ui.price')); ?></th><th><?php echo e(__('ui.quantity')); ?></th><th><?php echo e(__('ui.total')); ?></th><th></th></tr>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="display:flex;gap:.75rem;align-items:center">
                            <img src="<?php echo e($item['image'] ? asset('storage/'.$item['image']) : asset('img/placeholder.svg')); ?>" alt="" width="56" height="56" style="border-radius:8px;object-fit:cover">
                            <span><?php echo e($item['name']); ?><br><span class="meta"><?php echo e($item['variant_name']); ?></span></span>
                        </td>
                        <td><?php echo e(number_format($item['unit_price'], 3)); ?></td>
                        <td>
                            <form action="<?php echo e(route('cart.update')); ?>" method="post">
                                <?php echo csrf_field(); ?> <input type="hidden" name="key" value="<?php echo e($key); ?>">
                                <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="0" max="99" style="width:80px" aria-label="<?php echo e(__('ui.quantity')); ?>" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td><?php echo e(number_format($item['unit_price'] * $item['quantity'], 3)); ?> د.ت</td>
                        <td>
                            <form action="<?php echo e(route('cart.remove')); ?>" method="post">
                                <?php echo csrf_field(); ?> <input type="hidden" name="key" value="<?php echo e($key); ?>">
                                <button class="no" style="background:none;border:0;cursor:pointer"><?php echo e(__('ui.delete')); ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        </div>
        <div class="head" style="margin-top:1.5rem;align-items:center">
            <strong><?php echo e(__('ui.subtotal')); ?>: <?php echo e(number_format($subtotal, 3)); ?> د.ت</strong>
            <a href="<?php echo e(route('checkout.index')); ?>" class="btn"><?php echo e(__('ui.checkout')); ?></a>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/cart/index.blade.php ENDPATH**/ ?>