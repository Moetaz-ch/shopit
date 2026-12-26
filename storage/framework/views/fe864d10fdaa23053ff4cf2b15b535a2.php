<?php $__env->startSection('title', $product->exists ? __('ui.edit') : __('ui.add')); ?>
<?php $__env->startSection('content'); ?>
    <form class="box" method="post" enctype="multipart/form-data" action="<?php echo e($product->exists ? route('admin.products.update', $product) : route('admin.products.store')); ?>">
        <?php echo csrf_field(); ?> <?php if($product->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <div class="row">
            <?php $__currentLoopData = ['ar', 'fr', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><label><?php echo e(__('ui.name')); ?> <?php echo e(strtoupper($l)); ?></label><input name="name_<?php echo e($l); ?>" required value="<?php echo e(old("name_$l", $product->{"name_$l"})); ?>"></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="row">
            <div><label><?php echo e(__('ui.category')); ?></label><select name="category_id"><option value=""></option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(old('category_id', $product->category_id) == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label><?php echo e(__('ui.brand')); ?></label><select name="brand_id"><option value=""></option><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->id); ?>" <?php if(old('brand_id', $product->brand_id) == $b->id): echo 'selected'; endif; ?>><?php echo e($b->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label><?php echo e(__('ui.sku')); ?></label><input name="sku" value="<?php echo e(old('sku', $product->sku)); ?>"></div>
        </div>
        <div class="row">
            <div><label><?php echo e(__('ui.price')); ?> (TND)</label><input type="number" step="0.001" min="0" name="price" required value="<?php echo e(old('price', $product->price)); ?>"></div>
            <div><label><?php echo e(__('ui.compare_price')); ?></label><input type="number" step="0.001" min="0" name="compare_price" value="<?php echo e(old('compare_price', $product->compare_price)); ?>"></div>
            <div><label><?php echo e(__('ui.stock')); ?></label><input type="number" min="0" name="stock" required value="<?php echo e(old('stock', $product->stock ?? 0)); ?>"></div>
            <div><label><?php echo e(__('ui.sort_order')); ?></label><input type="number" min="0" name="sort_order" value="<?php echo e(old('sort_order', $product->sort_order ?? 0)); ?>"></div>
        </div>
        <div class="row">
            <?php $__currentLoopData = ['track_stock' => true, 'is_active' => true, 'is_featured' => false]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $default): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="check"><input type="checkbox" name="<?php echo e($k); ?>" value="1" <?php if($product->exists ? $product->$k : $default): echo 'checked'; endif; ?>> <?php echo e(__('ui.'.['track_stock' => 'track_stock', 'is_active' => 'active', 'is_featured' => 'featured'][$k])); ?></label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__currentLoopData = ['short_description' => 2, 'description' => 4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="row">
                <?php $__currentLoopData = ['ar', 'fr', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><label><?php echo e(__("ui.$field")); ?> <?php echo e(strtoupper($l)); ?></label><textarea name="<?php echo e($field); ?>_<?php echo e($l); ?>" rows="<?php echo e($rows); ?>"><?php echo e(old($field.'_'.$l, $product->{$field.'_'.$l})); ?></textarea></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <label><?php echo e(__('ui.image')); ?> (<?php echo e(__('ui.images_help')); ?>)</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
        <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin:.75rem 0">
            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="check"><img class="thumb" src="<?php echo e($img->url()); ?>" alt=""><input type="checkbox" name="remove_images[]" value="<?php echo e($img->id); ?>"> <?php echo e(__('ui.remove_image')); ?></label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button class="btn"><?php echo e(__('ui.save')); ?></button> <a href="<?php echo e(route('admin.products.index')); ?>"><?php echo e(__('ui.cancel')); ?></a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/products/form.blade.php ENDPATH**/ ?>