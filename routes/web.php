<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerReservationController;
use App\Http\Controllers\DemoGatewayController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderBoardController;
use App\Http\Controllers\SslCommerzCallbackController;
use App\Http\Controllers\TableAvailabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/tables/availability', TableAvailabilityController::class)->name('tables.availability');
Route::get('/orders/live', OrderBoardController::class)->name('orders.live');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('show');
    Route::post('/items', [CartController::class, 'store'])->name('store');
    Route::patch('/items/{key}', [CartController::class, 'update'])
        ->name('update')->where('key', '[a-f0-9]{32}');
    Route::delete('/items/{key}', [CartController::class, 'destroy'])
        ->name('destroy')->where('key', '[a-f0-9]{32}');
});

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::post('/demo-login/{role}', DemoLoginController::class)
        ->name('demo.login')->where('role', 'admin|customer');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Customer: checkout ar nijer order
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::get('/orders/{order}/status', [CustomerOrderController::class, 'status'])->whereNumber('order')->name('orders.status');
    Route::get('/orders/{order}/receipt', [CustomerOrderController::class, 'receipt'])->whereNumber('order')->name('orders.receipt');
    Route::post('/orders/{order}/pay', [CustomerOrderController::class, 'pay'])->whereNumber('order')->name('orders.pay');

    // Account
    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::patch('/account', [AccountController::class, 'update'])->name('account.update');

    // Table reservation
    Route::get('/reservations/create', [CustomerReservationController::class, 'create'])->name('reservations.create');
    Route::get('/reservations/availability', [CustomerReservationController::class, 'availability'])->name('reservations.availability');
    Route::post('/reservations', [CustomerReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [CustomerReservationController::class, 'destroy'])
        ->whereNumber('reservation')->name('reservations.destroy');
});

// SSLCommerz callback (login chhara, CSRF chhara)
Route::prefix('payment/sslcommerz')->name('payment.sslcommerz.')->group(function () {
    Route::match(['get', 'post'], 'success', [SslCommerzCallbackController::class, 'success'])->name('success');
    Route::match(['get', 'post'], 'fail', [SslCommerzCallbackController::class, 'fail'])->name('fail');
    Route::match(['get', 'post'], 'cancel', [SslCommerzCallbackController::class, 'cancel'])->name('cancel');
    Route::post('ipn', [SslCommerzCallbackController::class, 'ipn'])->name('ipn');
});

// Demo payment gateway (signed URL chhara khola jay na)
Route::middleware('signed')->prefix('payment/demo')->name('payment.demo.')->group(function () {
    Route::get('{order}', [DemoGatewayController::class, 'show'])->whereNumber('order')->name('show');
    Route::post('{order}', [DemoGatewayController::class, 'submit'])->whereNumber('order')->name('submit');
});

// Admin: login + admin role dui-i lagbe
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Live orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/feed', [OrderController::class, 'feed'])->name('orders.feed');
    Route::patch('orders/{order}/advance', [OrderController::class, 'advance'])->name('orders.advance');
    Route::patch('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Menu
    Route::resource('products', ProductController::class)->except('show');
    Route::patch('products/{product}/stock', [ProductController::class, 'stock'])->name('products.stock');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

    // Hero banners ar tables
    Route::resource('banners', BannerController::class)->except('show');
    Route::patch('banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');
    Route::resource('tables', TableController::class)->except('show');
    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
});

// Legal pages
Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/terms', 'legal.terms')->name('terms');

Route::fallback(fn () => abort(404));
