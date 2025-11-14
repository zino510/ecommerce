<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute aplikasi utama + fitur e-commerce lengkap
|
*/

// ==========================
// HALAMAN PUBLIK
// ==========================
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Search & Filter
Route::get('/search', [ProductController::class, 'index'])->name('search');
Route::get('/category/{categoryId}/products', [ProductController::class, 'getByCategory'])->name('category.products');

// Public Profile
Route::get('/seller/{userId}', [ProfileController::class, 'show'])->name('profile.show');

// ==========================
// KERANJANG BELANJA (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cartItemId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/summary', [CartController::class, 'getSummary'])->name('cart.summary');
});

// ==========================
// CHECKOUT (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/address', [CheckoutController::class, 'saveAddress'])->name('checkout.address');
});

// ==========================
// PESANAN (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/{orderId}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/order/{orderId}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
    Route::post('/order/{orderId}/mark-received', [OrderController::class, 'markAsReceived'])->name('order.mark-received');
    Route::post('/order-item/{orderItemId}/review', [OrderController::class, 'addReview'])->name('order.review');
    Route::get('/order/{orderId}/invoice', [OrderController::class, 'downloadInvoice'])->name('order.invoice');
});

// ==========================
// PAYMENT (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/payment/{orderId}', [PaymentController::class, 'showPaymentPage'])->name('payment.show');
    Route::post('/payment/{orderId}/redirect', [PaymentController::class, 'redirectToGateway'])->name('payment.redirect');
    Route::get('/payment/{orderId}/callback', [PaymentController::class, 'callback'])->name('payment.callback');
});

// ==========================
// WISHLIST (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{productId}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/toggle/{productId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/check/{productId}', [WishlistController::class, 'isInWishlist'])->name('wishlist.check');
    Route::get('/wishlist/count', [WishlistController::class, 'getCount'])->name('wishlist.count');
});

// ==========================
// DASHBOARD & PROFILE (Protected)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================
// AUTHENTICATION (Breeze Routes)
// ==========================
require __DIR__.'/auth.php';
