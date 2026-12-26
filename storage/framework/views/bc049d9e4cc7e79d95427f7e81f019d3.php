<?php $__env->startSection('title', __('ui.products')); ?>
<?php $__env->startSection('content'); ?>
    <form class="box row">
        <input name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('ui.search')); ?>">
        <button class="btn alt"><?php echo e(__('ui.filter')); ?></button>
        <a class="btn" href="<?php echo e(route('admin.products.create')); ?>"><?php echo e(__('ui.add')); ?></a>
    </form>
    <div class="box">
        <table>
            <tr><?php $__currentLoopData = ['image', 'name', 'sku', 'category', 'brand', 'price', 'compare_price', 'stock', 'sold', 'rating', 'active', 'actions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e(__("ui.$h")); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><img class="thumb" src="<?php echo e($p->primaryImage()?->url() ?? asset('img/placeholder.svg')); ?>" alt=""></td>
                    <td><?php echo e($p->name()); ?></td><td><?php echo e($p->sku); ?></td><td><?php echo e($p->category?->name()); ?></td><td><?php echo e($p->brand?->name); ?></td>
                    <td><?php echo e(number_format($p->price, 3)); ?></td><td><?php echo e($p->compare_price ? number_format($p->compare_price, 3) : ''); ?></td>
                    <td class="<?php echo e($p->track_stock && $p->stock <= 5 ? 'no' : ''); ?>"><?php echo e($p->track_stock ? $p->stock : '∞'); ?></td>
                    <td><?php echo e((int) $p->sold); ?></td>
                    <td><?php echo e($p->rating_count ? number_format($p->rating, 1).' ★ ('.$p->rating_count.')' : ''); ?></td>
                    <td><?php echo e($p->is_active ? __('ui.yes') : __('ui.no')); ?></td>
                    <td style="white-space:nowrap">
                        <a class="btn sm" href="<?php echo e(route('admin.products.edit', $p)); ?>"><?php echo e(__('ui.edit')); ?></a>
                        <form style="display:inline" method="post" action="<?php echo e(route('admin.products.destroy', $p)); ?>" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from(__('ui.confirm_delete'))->toHtml() ?>)"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm"><?php echo e(__('ui.delete')); ?></button></form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="12"><?php echo e(__('ui.empty')); ?></td></tr>
            <?php endif; ?>
        </table>
    </div>
    <?php echo e($products->links('components.pager')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/products/index.blade.php ENDPATH**/ ?>