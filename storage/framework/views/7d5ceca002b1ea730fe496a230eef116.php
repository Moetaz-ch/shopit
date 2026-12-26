<?php $__env->startSection('title', __('ui.checkout')); ?>
<?php $__env->startSection('content'); ?>
    <h1><?php echo e(__('ui.checkout')); ?></h1>
    <div class="two">
        <form action="<?php echo e(route('checkout.store')); ?>" method="post" class="box">
            <?php echo csrf_field(); ?>
            <?php $__currentLoopData = [
                ['first_name' => [__('ui.first_name'), 'text', true], 'last_name' => [__('ui.last_name'), 'text', true]],
                ['customer_phone' => [__('checkout.phone'), 'tel', true], 'phone2' => [__('ui.phone2'), 'tel', false]],
                ['customer_email' => [__('checkout.email'), 'email', false]],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row">
                    <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => [$label, $type, $required]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><label for="<?php echo e($name); ?>"><?php echo e($label); ?></label>
                            <input id="<?php echo e($name); ?>" type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" value="<?php echo e(old($name)); ?>" <?php if($required): echo 'required'; endif; ?>></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="row">
                <div><label for="gov"><?php echo e(__('checkout.governorate')); ?></label>
                    <select id="gov" name="governorate_id" required>
                        <option value=""><?php echo e(__('checkout.governorate')); ?></option>
                        <?php $__currentLoopData = $governorates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($g->id); ?>" data-fee="<?php echo e($g->delivery_fee); ?>" <?php if(old('governorate_id') == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name()); ?> (<?php echo e(number_format($g->delivery_fee, 3)); ?> د.ت)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></div>
                <div><label for="city"><?php echo e(__('checkout.city')); ?></label><input id="city" name="city" required value="<?php echo e(old('city')); ?>"></div>
                <div><label for="zip"><?php echo e(__('ui.postal_code')); ?></label><input id="zip" name="postal_code" maxlength="10" value="<?php echo e(old('postal_code')); ?>"></div>
            </div>
            <div class="row"><div><label for="addr"><?php echo e(__('checkout.address')); ?></label><textarea id="addr" name="address" rows="2" required maxlength="255"><?php echo e(old('address')); ?></textarea></div></div>
            <div class="row"><div><label for="notes"><?php echo e(__('checkout.notes')); ?></label><textarea id="notes" name="notes" rows="2"><?php echo e(old('notes')); ?></textarea></div></div>
            <p class="alert"><?php echo e(__('checkout.cod_only')); ?></p>
            <button class="btn" style="width:100%"><?php echo e(__('messages.place_order')); ?></button>
        </form>
        <div class="box">
            <h2><?php echo e(__('ui.panier')); ?></h2>
            <table>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($item['name']); ?> <?php echo e($item['variant_name']); ?> × <?php echo e($item['quantity']); ?></td><td><?php echo e(number_format($item['unit_price'] * $item['quantity'], 3)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr><th><?php echo e(__('ui.subtotal')); ?></th><td><?php echo e(number_format($subtotal, 3)); ?> د.ت</td></tr>
                <tr><th><?php echo e(__('ui.delivery')); ?></th><td><span id="fee">0.000</span> د.ت</td></tr>
                <tr><th><?php echo e(__('ui.total')); ?></th><td><strong><span id="total"><?php echo e(number_format($subtotal, 3)); ?></span> د.ت</strong></td></tr>
            </table>
        </div>
    </div>
    <script>
    (() => {
        const gov = document.getElementById('gov'), subtotal = <?php echo e((float) $subtotal); ?>;
        const update = () => {
            const fee = parseFloat(gov.selectedOptions[0].dataset.fee || 0);
            document.getElementById('fee').textContent = fee.toFixed(3);
            document.getElementById('total').textContent = (subtotal + fee).toFixed(3);
        };
        gov.onchange = update; update();
    })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/checkout/index.blade.php ENDPATH**/ ?>