
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ServiceController;
use App\Http\Controllers\Customer\MeasurementController;
use App\Http\Controllers\Admin\CatalogController;
use App\Models\Catalog;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController as LandingDashboardController;
use App\Http\Controllers\ArtikelController;


// Halaman bawaan Laravel
Route::get('/', function () {
    return view('welcome');
});

// Home Silhouette & Co.
Route::get('/home', function () {
    return view('home');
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
Route::get('/katalog', function () {
    $catalogs = Catalog::where('is_active', true)
        ->latest()
        ->get();

    return view('catalog.index', compact('catalogs'));
})->name('catalog.index');

// Detail katalog
Route::get('/katalog/{catalog}', function (Catalog $catalog) {
    abort_unless($catalog->is_active, 404);

    return view('catalog.show', compact('catalog'));
})->name('catalog.show');

// Kelola katalog oleh Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('catalogs', CatalogController::class);
});

// Data Ukuran Pelanggan
Route::get('/customer/ukuran', [MeasurementController::class, 'index'])
    ->name('customer.ukuran.index');

Route::get('/customer/ukuran/tambah', [MeasurementController::class, 'create'])
    ->name('customer.ukuran.create');

Route::post('/customer/ukuran', [MeasurementController::class, 'store'])
    ->name('customer.ukuran.store');

// Booking Kunjungan (khusus pelanggan yang sudah login)
Route::middleware('auth')->group(function () {

    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    // Cek ketersediaan sesi
    Route::get('/booking/availability', [BookingController::class, 'availability'])
        ->name('booking.availability');

    // Simpan booking
    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

});

// Autentikasi Pelanggan
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Landing Page untuk pengunjung
Route::get('/dashboard', [LandingDashboardController::class, 'index'])
    ->name('dashboard');

//artikel
Route::get('/artikel', function () {
    return view('artikel.index');
})->name('artikel.index');

Route::get('/artikel', [ArtikelController::class, 'index'])
    ->name('artikel.index');

Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])
    ->name('artikel.show');

