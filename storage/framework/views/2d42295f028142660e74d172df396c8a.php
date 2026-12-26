<form action="<?php echo e(route('products.index')); ?>" class="box" style="margin-bottom:1.5rem">
    <div class="row">
        <div><label for="fq"><?php echo e(__('ui.search')); ?></label><input id="fq" name="q" value="<?php echo e(request('q')); ?>"></div>
        <?php $__currentLoopData = ['category' => $categories, 'brand' => $brands]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $options): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><label for="f<?php echo e($key); ?>"><?php echo e(__('ui.'.$key)); ?></label>
                <select id="f<?php echo e($key); ?>" name="<?php echo e($key); ?>">
                    <option value=""><?php echo e(__('ui.all')); ?></option>
                    <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($o->slug); ?>" <?php if(request($key) === $o->slug): echo 'selected'; endif; ?>><?php echo e($key === 'brand' ? $o->name : $o->name()); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div><label for="fmin"><?php echo e(__('ui.min_price')); ?></label><input id="fmin" type="number" min="0" step="any" name="min" value="<?php echo e(request('min')); ?>"></div>
        <div><label for="fmax"><?php echo e(__('ui.max_price')); ?></label><input id="fmax" type="number" min="0" step="any" name="max" value="<?php echo e(request('max')); ?>"></div>
        <div><label for="fsort"><?php echo e(__('ui.sort')); ?></label>
            <select id="fsort" name="sort">
                <?php $__currentLoopData = ['new', 'price_asc', 'price_desc', 'rating']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(request('sort') === $s): echo 'selected'; endif; ?>><?php echo e(__('ui.sort_'.$s)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;align-items:center">
        <label class="check"><input type="checkbox" name="stock" value="1" <?php if(request('stock')): echo 'checked'; endif; ?>> <?php echo e(__('ui.only_stock')); ?></label>
        <label class="check"><input type="checkbox" name="sale" value="1" <?php if(request('sale')): echo 'checked'; endif; ?>> <?php echo e(__('ui.only_sale')); ?></label>
        <button class="btn alt"><?php echo e(__('ui.filter')); ?></button>
        <a href="<?php echo e(route('products.index')); ?>"><?php echo e(__('ui.reset')); ?></a>
    </div>
</form>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/components/filters.blade.php ENDPATH**/ ?>