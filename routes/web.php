<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductPageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\PaymentController;


use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomOrderController as AdminCustomOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/tentang-kami', 'user.about')->name('about.index');
Route::view('/kontak', 'user.contact')->name('contact.index');
Route::view('/bantuan', 'user.help')->name('help.index');

Route::get('/produk', [ProductPageController::class, 'index'])
    ->name('products.index');

Route::get('/kategori/{category}', [ProductPageController::class, 'category'])
    ->name('products.category');

Route::get('/produk/{slug}', [ProductPageController::class, 'show'])
    ->name('products.show');

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{product}', [CartController::class, 'store'])
    ->name('cart.store');

Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

Route::middleware('auth')->group(function () {



    Route::get('/pesanan-saya', [UserOrderController::class, 'index'])
        ->name('user.orders');

    Route::get('/pesanan-saya/{order}', [UserOrderController::class, 'show'])
        ->name('user.orders.show');

    Route::get('/pesanan/{order}/pembayaran', [PaymentController::class, 'create'])
        ->name('user.payments.create');

    Route::post('/pesanan/{order}/pembayaran', [PaymentController::class, 'store'])
        ->name('user.payments.store');

    Route::get('/pesanan-custom', [CustomOrderController::class, 'index'])
        ->name('custom.index');

    Route::get('/pesanan-custom/buat', [CustomOrderController::class, 'create'])
        ->name('custom.create');

    Route::post('/pesanan-custom', [CustomOrderController::class, 'store'])
        ->name('custom.store');

    Route::get('/pesanan-custom/{customOrder}', [CustomOrderController::class, 'show'])
        ->name('custom.show');

    Route::patch('/pesanan-custom/{customOrder}/status', [CustomOrderController::class, 'updateUserStatus'])
        ->name('custom.updateUserStatus');

});

Route::patch('/keranjang/tambah/{id}', [CartController::class,'increase'])
    ->name('cart.increase');

Route::patch('/keranjang/kurang/{id}', [CartController::class,'decrease'])
    ->name('cart.decrease');

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');

})->middleware('auth')->name('dashboard');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'index'])->name('profile');
        Route::get('/profile/edit', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');

        Route::resource('categories', CategoryController::class);

        Route::resource('products', ProductController::class);

        Route::resource('orders', OrderController::class);

        Route::patch('orders/{order}/status', [OrderController::class,'updateStatus'])->name('orders.updateStatus');

        Route::resource('payments', AdminPaymentController::class)->only(['index', 'show']);
        Route::patch('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
        Route::patch('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        Route::resource('custom-orders', AdminCustomOrderController::class);
        
        Route::patch('custom-orders/{customOrder}/status', [AdminCustomOrderController::class, 'updateStatus'])->name('custom-orders.updateStatus');
        Route::patch('custom-orders/{customOrder}/estimate', [AdminCustomOrderController::class, 'updateEstimate'])->name('custom-orders.updateEstimate');

    });

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';