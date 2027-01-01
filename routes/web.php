<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ServiceController;
use App\Http\Controllers\Customer\MeasurementController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\CatalogController as CustomerCatalogController;
use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController as LandingDashboardController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Models\Catalog;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// Halaman bawaan Laravel
Route::get('/', function () {
    return view('welcome');
});

// Home Silhouette & Co.
Route::get('/home', function () {
    $promos = Catalog::where('is_active', true)
        ->where('is_promo', true)
        ->whereNotNull('discount_price')
        ->where(function ($query) {
            $query->whereNull('promo_start')
                ->orWhereDate('promo_start', '<=', today());
        })
        ->where(function ($query) {
            $query->whereNull('promo_end')
                ->orWhereDate('promo_end', '>=', today());
        })
        ->latest()
        ->take(3)
        ->get();

    return view('home', compact('promos'));
})->name('home');

// Dashboard Customer
Route::get('/customer/dashboard', [DashboardController::class, 'index'])
    ->name('customer.dashboard');

// Profile Customer
Route::middleware('auth')->group(function () {
    Route::get('/customer/profile', [ProfileController::class, 'index'])
        ->name('customer.profile');

    Route::put('/customer/profile', [ProfileController::class, 'update'])
        ->name('customer.profile.update');
});

// Katalog untuk pelanggan
Route::get('/katalog', [CustomerCatalogController::class, 'index'])
    ->name('catalog.index');

// Detail katalog pelanggan
Route::get('/katalog/{catalog}', [CustomerCatalogController::class, 'show'])
    ->name('catalog.show');

// Profil Ukuran Pelanggan
Route::middleware('auth')->group(function () {
    Route::get('/customer/ukuran', [MeasurementController::class, 'index'])
        ->name('customer.ukuran.index');

    Route::get('/customer/ukuran/tambah', [MeasurementController::class, 'create'])
        ->name('customer.ukuran.create');

    Route::post('/customer/ukuran', [MeasurementController::class, 'store'])
        ->name('customer.ukuran.store');

    Route::get('/customer/ukuran/{id}', [MeasurementController::class, 'show'])
        ->name('customer.ukuran.show');

    Route::get('/customer/ukuran/{id}/edit', [MeasurementController::class, 'edit'])
        ->name('customer.ukuran.edit');

    Route::put('/customer/ukuran/{id}', [MeasurementController::class, 'update'])
        ->name('customer.ukuran.update');
});

// Booking Kunjungan
Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    Route::get('/booking/availability', [BookingController::class, 'availability'])
        ->name('booking.availability');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::post('/booking/{bookingId}/cancel', [BookingController::class, 'cancel'])
    ->name('booking.cancel');
});

// Auth guest routes
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');

    // Reset Password langsung untuk demo
    Route::get('/reset-password', [AuthController::class, 'resetPasswordForm'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Landing Page untuk pengunjung
Route::get('/dashboard', [LandingDashboardController::class, 'index'])
    ->name('dashboard');

// Artikel
Route::get('/artikel', [ArtikelController::class, 'index'])
    ->name('artikel.index');

Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])
    ->name('artikel.show');

// Keranjang Belanja dan Checkout
Route::middleware('auth')->group(function () {

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');

    Route::put('/keranjang/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // Pesanan Saya
    Route::get('/pesanan-saya', [OrderController::class, 'index'])
        ->name('customer.orders.index');

    Route::get('/pesanan-saya/{id}', [OrderController::class, 'show'])
        ->name('customer.orders.show');

    // Pembayaran
    Route::get('/pesanan-saya/{orderId}/pembayaran', [PaymentController::class, 'create'])
        ->name('customer.payments.create');

    Route::post('/pesanan-saya/{orderId}/pembayaran', [PaymentController::class, 'store'])
        ->name('customer.payments.store');

        // Notifikasi Pelanggan
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('customer.notifications.index');

    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
        ->name('customer.notifications.readAll');

    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])
        ->name('customer.notifications.read');
});

Route::middleware('auth')->group(function () {
    // Ulasan Produk
    Route::post('/ulasan', [ReviewController::class, 'store'])
        ->name('customer.reviews.store');

    Route::put('/ulasan/{review}', [ReviewController::class, 'update'])
        ->name('customer.reviews.update');

    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])
        ->name('customer.reviews.destroy');
});   

// Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Katalog
        Route::resource('catalogs', AdminCatalogController::class);

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'update'])
            ->name('orders.update');
    });