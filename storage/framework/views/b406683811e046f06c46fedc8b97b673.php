<?php $__env->startSection('title', __("ui.$type")); ?>
<?php $__env->startSection('content'); ?>
    <form class="box" method="post" enctype="multipart/form-data" action="<?php echo e(route('admin.content.save', ['type' => $type, 'id' => $editing?->id])); ?>">
        <?php echo csrf_field(); ?>
        <div class="row">
            <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    [$base, $lang] = preg_match('/^(\w+)_(ar|fr|en)$/', $f, $m) ? [$m[1], strtoupper($m[2])] : [$f, ''];
                ?>
                <div><label><?php echo e(__("ui.$base")); ?> <?php echo e($lang); ?></label>
                    <?php if($f === 'image'): ?>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    <?php elseif($base === 'body'): ?>
                        <textarea name="<?php echo e($f); ?>" rows="6"><?php echo e(old($f, $editing?->$f)); ?></textarea>
                    <?php else: ?>
                        <input name="<?php echo e($f); ?>" value="<?php echo e(old($f, $editing?->$f)); ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div><label><?php echo e(__('ui.sort_order')); ?></label><input type="number" min="0" name="sort_order" value="<?php echo e($editing?->sort_order ?? 0); ?>"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" <?php if($editing?->is_active ?? true): echo 'checked'; endif; ?>> <?php echo e(__('ui.active')); ?></label>
        </div>
        <button class="btn"><?php echo e($editing ? __('ui.save') : __('ui.add')); ?></button>
    </form>
    <div class="box">
        <table>
            <tr><th><?php echo e($type === 'brands' ? __('ui.name') : __('ui.title')); ?></th><th><?php echo e(__('ui.image')); ?></th><th><?php echo e(__('ui.sort_order')); ?></th><th><?php echo e(__('ui.active')); ?></th><th><?php echo e(__('ui.actions')); ?></th></tr>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($type === 'brands' ? $row->name : $row->tr('title')); ?></td>
                    <td><?php if($row->image): ?><img class="thumb" src="<?php echo e(asset('storage/'.$row->image)); ?>" alt=""><?php endif; ?></td>
                    <td><?php echo e($row->sort_order); ?></td><td><?php echo e($row->is_active ? __('ui.yes') : __('ui.no')); ?></td>
                    <td style="white-space:nowrap"><a class="btn sm" href="?edit=<?php echo e($row->id); ?>"><?php echo e(__('ui.edit')); ?></a>
                        <form style="display:inline" method="post" action="<?php echo e(route('admin.content.destroy', [$type, $row->id])); ?>" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from(__('ui.confirm_delete'))->toHtml() ?>)"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm"><?php echo e(__('ui.delete')); ?></button></form></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5"><?php echo e(__('ui.empty')); ?></td></tr>
            <?php endif; ?>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/admin/content.blade.php ENDPATH**/ ?>