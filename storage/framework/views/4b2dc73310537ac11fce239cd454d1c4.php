<?php $__env->startSection('content'); ?>
    <?php if($slides->isNotEmpty()): ?>
    <div class="hero">
        <div class="track" id="track">
            <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="slide">
                    <img class="<?php echo e($slide->image ? '' : 'art'); ?>" src="<?php echo e($slide->image ? asset('storage/'.$slide->image) : asset('img/slide-'.($i % 3 + 1).'.svg')); ?>" alt="">
                    <div class="txt">
                        <h2><?php echo e($slide->tr('title')); ?></h2>
                        <p><?php echo e($slide->tr('subtitle')); ?></p>
                        <?php if($slide->link): ?><a class="btn" href="<?php echo e($slide->link); ?>"><?php echo e(__('ui.view_all')); ?></a><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($slides->count() > 1): ?>
        <div class="nav">
            <button type="button" data-step="-1" aria-label="<?php echo e(__('ui.previous')); ?>"><?php echo e(app()->getLocale() === 'ar' ? '›' : '‹'); ?></button>
            <button type="button" data-step="1" aria-label="<?php echo e(__('ui.next')); ?>"><?php echo e(app()->getLocale() === 'ar' ? '‹' : '›'); ?></button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="perks"><span><?php echo e(__('ui.perk_cod')); ?></span><span><?php echo e(__('ui.perk_delivery')); ?></span><span><?php echo e(__('ui.perk_call')); ?></span></div>

    <section class="block">
        <div class="head"><h2><?php echo e(__('ui.categories')); ?></h2></div>
        <div class="chips">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="chip" href="<?php echo e(route('products.index', ['category' => $c->slug])); ?>"><?php echo e($c->name()); ?><small><?php echo e($c->products_count); ?></small></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="block"><?php echo $__env->make('components.filters', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></section>

    <?php $__currentLoopData = ['picks' => [$featured, []], 'sale' => [$sale, ['sale' => 1]], 'new' => [$latest, []]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$list, $query]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($list->isNotEmpty()): ?>
        <section class="block">
            <div class="head"><h2><?php echo e(__('ui.'.$key)); ?></h2><a href="<?php echo e(route('products.index', $query)); ?>"><?php echo e(__('ui.view_all')); ?></a></div>
            <div class="grid"><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('components.product-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </section>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($brands->isNotEmpty()): ?>
    <section class="block">
        <div class="head"><h2><?php echo e(__('ui.brands')); ?></h2></div>
        <div class="chips">
            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="chip" href="<?php echo e(route('products.index', ['brand' => $b->slug])); ?>">
                    <?php if($b->image): ?><img src="<?php echo e(asset('storage/'.$b->image)); ?>" alt=""><?php endif; ?><?php echo e($b->name); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <?php endif; ?>

    <script>
    (() => {
        const track = document.getElementById('track');
        if (!track || track.children.length < 2) return;
        const sign = document.documentElement.dir === 'rtl' ? -1 : 1, n = track.children.length;
        const go = step => {
            const i = (Math.round(Math.abs(track.scrollLeft) / track.clientWidth) + step + n) % n;
            track.scrollTo({left: sign * i * track.clientWidth, behavior: 'smooth'});
        };
        document.querySelectorAll('[data-step]').forEach(b => b.onclick = () => go(+b.dataset.step));
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setInterval(() => { if (!track.parentElement.matches(':hover, :focus-within')) go(1); }, 6000);
        }
    })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/frontend/home/index.blade.php ENDPATH**/ ?>