<?php if($paginator->hasPages()): ?>
<nav class="pager">
    <?php if (! ($paginator->onFirstPage())): ?><a class="btn" href="<?php echo e($paginator->previousPageUrl()); ?>"><?php echo e(__('ui.previous')); ?></a><?php endif; ?>
    <span><?php echo e($paginator->currentPage()); ?> / <?php echo e($paginator->lastPage()); ?></span>
    <?php if($paginator->hasMorePages()): ?><a class="btn" href="<?php echo e($paginator->nextPageUrl()); ?>"><?php echo e(__('ui.next')); ?></a><?php endif; ?>
</nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/components/pager.blade.php ENDPATH**/ ?>