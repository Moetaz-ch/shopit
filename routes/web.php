<?php

use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderTrackingController;
use App\Http\Controllers\Frontend\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Locale switcher (no prefix)
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'fr', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Frontend (public store)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::redirect('/cart', '/panier');
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/panier/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/product/{product}/review', [ProductController::class, 'review'])
    ->middleware('throttle:5,10')->name('reviews.store');

Route::get('/page/{slug}', function (string $slug) {
    return view('frontend.page', ['page' => \App\Models\Page::where('is_active', true)->where('slug', $slug)->firstOrFail()]);
})->name('page.show');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:15,10')
    ->name('checkout.store');
Route::get('/order/success/{orderNumber}', [CheckoutController::class, 'success'])->name('order.success');

Route::get('/track', [OrderTrackingController::class, 'index'])->name('order.track');
Route::post('/track', [OrderTrackingController::class, 'search'])
    ->middleware('throttle:10,5')
    ->name('order.track.search');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuth::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuth::class, 'login'])
        ->middleware('throttle:10,5')
        ->name('login.post');

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AdminAuth::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProduct::class)->except(['show']);
        Route::resource('categories', AdminCategory::class)->except(['show', 'create', 'edit']);
        Route::get('orders', [AdminOrder::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrder::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrder::class, 'updateStatus'])->name('orders.status');

        Route::get('notifications', fn () => response()->json(\App\Services\AdminNotifications::get()))->name('notifications');
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}', [ReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::prefix('content/{type}')->whereIn('type', ['brands', 'slides', 'pages'])->name('content.')->group(function () {
            Route::get('/', [ContentController::class, 'index'])->name('index');
            Route::post('/{id?}', [ContentController::class, 'save'])->name('save');
            Route::delete('/{id}', [ContentController::class, 'destroy'])->name('destroy');
        });

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
