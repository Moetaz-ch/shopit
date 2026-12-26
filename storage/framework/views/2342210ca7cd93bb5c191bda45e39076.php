<?php
    use App\Models\Setting;
    $store = Setting::storeName();
    $cart = app(\App\Services\CartService::class);
    $rtl = app()->getLocale() === 'ar';
?>
<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e($rtl ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', $store); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/store.css')); ?>">
    <style>:root{--primary:<?php echo e(Setting::primaryColor()); ?>;--accent:<?php echo e(Setting::accentColor()); ?>;--navbar:<?php echo e(Setting::get('navbar_color', '#14325c')); ?>}</style>
</head>
<body>
<header class="top">
    <div class="container">
        <a href="<?php echo e(route('home')); ?>" class="logo">
            <?php if($logo = Setting::logo()): ?><img src="<?php echo e($logo); ?>" alt="<?php echo e($store); ?>"><?php else: ?><?php echo e($store); ?><?php endif; ?>
        </a>
        <form class="search" action="<?php echo e(route('products.index')); ?>">
            <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('ui.search')); ?>" aria-label="<?php echo e(__('ui.search')); ?>">
        </form>
        <nav class="links">
            <a href="<?php echo e(route('products.index')); ?>"><?php echo e(__('ui.products')); ?></a>
            <a href="<?php echo e(route('order.track')); ?>"><?php echo e(__('ui.track')); ?></a>
            <details class="panier">
                <summary>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 9h18l-2 11H5L3 9Zm5 0 4-6 4 6M9 13v3m6-3v3"/></svg>
                    <?php echo e(__('ui.panier')); ?> <span class="count"><?php echo e($cart->count()); ?></span>
                </summary>
                <div class="drop">
                    <?php $__empty_1 = true; $__currentLoopData = $cart->items(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <p><?php echo e($item['name']); ?> × <?php echo e($item['quantity']); ?><br><strong><?php echo e(number_format($item['unit_price'] * $item['quantity'], 3)); ?> د.ت</strong></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p><?php echo e(__('ui.panier_empty')); ?></p>
                    <?php endif; ?>
                    <a class="btn" style="width:100%;margin-top:.75rem" href="<?php echo e(route('cart.index')); ?>"><?php echo e(__('ui.open_panier')); ?></a>
                </div>
            </details>
            <span class="lang" dir="ltr">
                <?php $__currentLoopData = ['ar' => 'AR', 'fr' => 'FR', 'en' => 'EN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('lang.switch', $code)); ?>" class="<?php echo e(app()->getLocale() === $code ? 'on' : ''); ?>"><?php echo e($label); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </span>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        <?php if(session('success')): ?><div class="alert"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('error')): ?><div class="alert err"><?php echo e(session('error')); ?></div><?php endif; ?>
        <?php if($errors->any()): ?><div class="alert err"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</main>
<footer>
    <div class="container">
        <div class="cols">
            <div><h3><?php echo e($store); ?></h3><p><?php echo e(__('ui.perk_cod')); ?></p><p><?php echo e(Setting::get('address_'.app()->getLocale())); ?></p></div>
            <div><h3><?php echo e(__('ui.categories')); ?></h3>
                <?php $__currentLoopData = \App\Models\Category::active()->orderBy('sort_order')->take(6)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('products.index', ['category' => $c->slug])); ?>"><?php echo e($c->name()); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div><h3><?php echo e(__('ui.information')); ?></h3>
                <?php $__currentLoopData = \App\Models\Page::where('is_active', true)->orderBy('sort_order')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('page.show', $p->slug)); ?>"><?php echo e($p->tr('title')); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('order.track')); ?>"><?php echo e(__('ui.track')); ?></a>
            </div>
            <div><h3><?php echo e(__('ui.contact')); ?></h3>
                <p dir="ltr"><?php echo e(Setting::get('phone')); ?></p><p><?php echo e(Setting::get('email')); ?></p>
                <?php if($wa = preg_replace('/\D/', '', (string) Setting::get('whatsapp'))): ?><a href="https://wa.me/<?php echo e($wa); ?>">WhatsApp</a><?php endif; ?>
            </div>
        </div>
        <p style="margin-top:1.5rem;opacity:.7">&copy; <?php echo e(date('Y')); ?> <?php echo e($store); ?></p>
    </div>
</footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\shopit-store-template\resources\views/layouts/store.blade.php ENDPATH**/ ?>