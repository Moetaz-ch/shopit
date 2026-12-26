<a href="<?php echo e(route('products.show', $product->slug)); ?>" class="card">
    <div class="pic">
        <img src="<?php echo e($product->primaryImage()?->url() ?? asset('img/placeholder.svg')); ?>" alt="<?php echo e($product->name()); ?>" loading="lazy">
        <?php if($product->hasDiscount()): ?><span class="tag" dir="ltr">-<?php echo e($product->discountPercent()); ?>%</span><?php endif; ?>
    </div>
    <div class="body">
        <span class="meta"><?php echo e($product->brand?->name ?? $product->category?->name()); ?></span>
        <strong><?php echo e($product->name()); ?></strong>
        <?php if($product->rating_count): ?><span class="meta"><span class="stars"><?php echo e(str_repeat('★', (int) round($product->rating))); ?></span> (<?php echo e($product->rating_count); ?>)</span><?php endif; ?>
        <span class="price"><?php echo e(number_format($product->price, 3)); ?> د.ت
            <?php if($product->hasDiscount()): ?><span class="old"><?php echo e(number_format($product->compare_price, 3)); ?></span><?php endif; ?>
        </span>
        <span class="meta <?php echo e($product->isInStock() ? 'ok' : 'no'); ?>">
            <?php echo e(! $product->isInStock() ? __('ui.out_of_stock') : ($product->track_stock ? __('ui.stock_left', ['count' => $product->stock]) : __('ui.in_stock'))); ?>

        </span>
    </div>
</a>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/components/product-card.blade.php ENDPATH**/ ?>