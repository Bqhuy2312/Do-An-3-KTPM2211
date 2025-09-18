<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Customer\HomepageController;
use App\Http\Controllers\Customer\cusProductController;
use App\Http\Controllers\Customer\cusReviewController;
use App\Http\Controllers\Customer\cusAuthController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;

// Customer Routes
Route::get('/', [HomepageController::class, 'index'])->name('customer.homepage');
// Login
Route::get('/login', [cusAuthController::class, 'loginForm'])->name('customer.auth.login');
Route::post('/login', [cusAuthController::class, 'login']);
// Register
Route::get('/register', [cusAuthController::class, 'registerForm'])->name('customer.auth.register');
Route::post('/register', [cusAuthController::class, 'register']);
// Logout
Route::post('/logout', [cusAuthController::class, 'logout'])->name('logout');
// Product
Route::get('/products', [cusProductController::class, 'index'])->name('customer.products.index');
Route::get('/products/{id}', [cusProductController::class, 'show'])->name('customer.products.show');
Route::post('/products/{id}/reviews', [cusReviewController::class, 'store'])->name('reviews.store');
// Profile
Route::get('/profile', [ProfileController::class, 'show'])->name('customer.profile.index');
Route::put('/profile', [ProfileController::class, 'update'])->name('customer.profile.update');
Route::get('/profile/history', [ProfileController::class, 'orderHistory'])->name('customer.profile.history');
Route::post('/profile/orders/{order}/cancel', [ProfileController::class, 'cancelOrder'])->name('customer.profile.orders.cancel');
// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/momo', function () {
    return view('customer.payments.momo');
})->name('checkout.momo');
// Route::get('/checkout/momo', [CheckoutController::class, 'momoPayment'])->name('checkout.momo');
Route::get('/checkout/banking', function () {
    return view('customer.payments.banking');
})->name('checkout.banking');


// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/', [AuthController::class, 'login']);  
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});
Route::group(['middleware' => 'auth'], function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('/admin/products', ProductController::class)->except(['show']);
    Route::resource('/admin/categories', CategoryController::class)->except(['show']);

    Route::resource('/admin/orders', OrderController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('/admin/reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::post('/admin/reviews/{id}/reply', [ReviewController::class, 'reply'])->name('admin.reviews.reply');
    Route::delete('/admin/reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');

    Route::post('/admin/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('admin.notifications.markAllRead');
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
});

// Test Database Connection
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        return "Kết nối thành công! Đang dùng database: <strong>$dbName</strong>";
    } catch (\Exception $e) {
        return "ết nối thất bại: " . $e->getMessage();
    }
});