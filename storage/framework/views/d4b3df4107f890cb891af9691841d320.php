<?php $__env->startSection('title', $product->name()); ?>
<?php $__env->startSection('content'); ?>
    <div class="two">
        <div>
            <img id="main" class="main-img" src="<?php echo e($product->primaryImage()?->url() ?? asset('img/placeholder.svg')); ?>" alt="<?php echo e($product->name()); ?>">
            <?php if($product->images->count() > 1): ?>
                <div class="thumbs"><?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><img src="<?php echo e($img->url()); ?>" alt="" onclick="document.getElementById('main').src=this.src"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <?php endif; ?>
        </div>
        <div>
            <h1><?php echo e($product->name()); ?></h1>
            <?php if($product->rating_count): ?><p><span class="stars"><?php echo e(str_repeat('★', (int) round($product->rating))); ?></span> <?php echo e(number_format($product->rating, 1)); ?> (<?php echo e($product->rating_count); ?>)</p><?php endif; ?>
            <p><span class="price" style="font-size:1.7rem"><span id="price"><?php echo e(number_format($product->price, 3)); ?></span> د.ت</span>
                <?php if($product->hasDiscount()): ?><span class="old"><?php echo e(number_format($product->compare_price, 3)); ?></span><?php endif; ?></p>
            <p style="margin:.75rem 0"><?php echo e($product->shortDescription()); ?></p>
            <table style="margin-bottom:1rem">
                <?php if($product->brand): ?><tr><th><?php echo e(__('ui.brand')); ?></th><td><?php echo e($product->brand->name); ?></td></tr><?php endif; ?>
                <?php if($product->category): ?><tr><th><?php echo e(__('ui.category')); ?></th><td><?php echo e($product->category->name()); ?></td></tr><?php endif; ?>
                <?php if($product->sku): ?><tr><th><?php echo e(__('ui.sku')); ?></th><td><?php echo e($product->sku); ?></td></tr><?php endif; ?>
                <tr><th><?php echo e(__('ui.stock')); ?></th><td>
                    <?php if($product->variants->isEmpty()): ?>
                        <?php echo e(! $product->isInStock() ? __('ui.out_of_stock') : ($product->track_stock ? __('ui.stock_left', ['count' => $product->stock]) : __('ui.in_stock'))); ?>

                    <?php else: ?>
                        <span id="stock"><?php echo e(__('ui.choose_option')); ?></span>
                    <?php endif; ?>
                </td></tr>
                <tr><th><?php echo e(__('ui.delivery')); ?></th><td><?php echo e(__('ui.delivery_extra')); ?></td></tr>
            </table>
            <?php if($product->variants->isNotEmpty() || $product->isInStock()): ?>
            <form action="<?php echo e(route('cart.add')); ?>" method="post" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                <?php if($product->variants->isNotEmpty()): ?>
                <div style="flex-basis:100%"><label for="variant"><?php echo e(__('ui.choose_option')); ?></label>
                    <select id="variant" name="variant_id" required>
                        <option value=""><?php echo e(__('ui.choose_option')); ?></option>
                        <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($v->id); ?>" data-price="<?php echo e(number_format($v->price ?? $product->price, 3)); ?>"
                                data-stock="<?php echo e(! $product->track_stock ? __('ui.in_stock') : ($v->stock > 0 ? __('ui.stock_left', ['count' => $v->stock]) : __('ui.out_of_stock'))); ?>"
                                <?php if($product->track_stock && $v->stock < 1): echo 'disabled'; endif; ?>><?php echo e($v->name()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php endif; ?>
                <input type="number" name="quantity" value="1" min="1" max="99" style="width:90px" aria-label="<?php echo e(__('ui.quantity')); ?>">
                <button class="btn"><?php echo e(__('ui.add_to_panier')); ?></button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if($product->description()): ?>
        <section class="block box"><h2><?php echo e(__('ui.description')); ?></h2><p><?php echo nl2br(e($product->description())); ?></p></section>
    <?php endif; ?>

    <section class="block two">
        <div class="box">
            <h2><?php echo e(__('ui.reviews')); ?></h2>
            <?php $__empty_1 = true; $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <p style="margin-top:.75rem"><span class="stars"><?php echo e(str_repeat('★', $r->rating)); ?></span> <strong><?php echo e($r->name); ?></strong><br><?php echo e($r->comment); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="meta"><?php echo e(__('ui.no_reviews')); ?></p>
            <?php endif; ?>
        </div>
        <form class="box" method="post" action="<?php echo e(route('reviews.store', $product)); ?>">
            <?php echo csrf_field(); ?>
            <h2><?php echo e(__('ui.write_review')); ?></h2>
            <div class="row">
                <div><label for="rn"><?php echo e(__('ui.name')); ?></label><input id="rn" name="name" required maxlength="80" value="<?php echo e(old('name')); ?>"></div>
                <div><label for="rr"><?php echo e(__('ui.rating')); ?></label><select id="rr" name="rating"><?php for($i = 5; $i >= 1; $i--): ?><option value="<?php echo e($i); ?>"><?php echo e(str_repeat('★', $i)); ?></option><?php endfor; ?></select></div>
            </div>
            <label for="rc"><?php echo e(__('ui.comment')); ?></label><textarea id="rc" name="comment" rows="3" maxlength="1000"><?php echo e(old('comment')); ?></textarea>
            <button class="btn alt" style="margin-top:.75rem"><?php echo e(__('ui.send')); ?></button>
        </form>
    </section>

    <?php if($related->isNotEmpty()): ?>
        <section class="block">
            <div class="head"><h2><?php echo e(__('ui.related')); ?></h2></div>
            <div class="grid"><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('components.product-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </section>
    <?php endif; ?>

    <script>
    document.getElementById('variant')?.addEventListener('change', e => {
        const o = e.target.selectedOptions[0];
        if (o.value) { document.getElementById('price').textContent = o.dataset.price; document.getElementById('stock').textContent = o.dataset.stock; }
    });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/product/show.blade.php ENDPATH**/ ?>