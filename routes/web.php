<?php
//admin
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;

// LOGIN
Route::get('/admin/login', [AuthController::class, 'showLogin']);
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout']);

// PROTECTED ADMIN
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
});

// Order admin
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/update', [OrderController::class, 'update']);
});













//user
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;

Route::get('/', [HomeController::class, 'index']);

// CART
Route::get('/cart', [CartController::class, 'index']);
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove']);

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'store']);


Route::get('/payment/{id}', [PaymentController::class, 'index']);
Route::post('/payment/{id}', [PaymentController::class, 'upload']);

// pesananku
Route::get('/cek-pesanan', [CheckoutController::class, 'form']);
Route::post('/cek-pesanan', [CheckoutController::class, 'cek']);
