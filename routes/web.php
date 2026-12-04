<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/masuk', [AccountController::class, 'loginForm'])->name('login');
Route::post('/masuk', [AccountController::class, 'login'])->name('login.store');
Route::post('/masuk/google', [AccountController::class, 'google'])->name('login.google');
Route::get('/daftar', [AccountController::class, 'registerForm'])->name('register');
Route::post('/daftar', [AccountController::class, 'register'])->name('register.store');
Route::get('/lupa-kata-sandi', [AccountController::class, 'forgotForm'])->name('password.forgot');
Route::post('/lupa-kata-sandi', [AccountController::class, 'forgot'])->name('password.forgot.store');
Route::get('/atur-kata-sandi', [AccountController::class, 'resetForm'])->name('password.reset');
Route::post('/atur-kata-sandi', [AccountController::class, 'reset'])->name('password.reset.store');
Route::post('/keluar', [AccountController::class, 'logout'])->name('logout');
Route::get('/syarat', [AccountController::class, 'terms'])->name('terms');

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/produk/{slug}', [StorefrontController::class, 'show'])->name('products.show');
Route::get('/keranjang', [StorefrontController::class, 'cart'])->name('cart');
Route::post('/keranjang', [StorefrontController::class, 'add'])->name('cart.store');
Route::patch('/keranjang', [StorefrontController::class, 'update'])->name('cart.update');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [StorefrontController::class, 'pay'])->name('checkout.store');
Route::get('/pembayaran', [StorefrontController::class, 'qris'])->name('qris');
Route::post('/pembayaran', [StorefrontController::class, 'confirm'])->name('qris.confirm');
Route::get('/berhasil', [StorefrontController::class, 'success'])->name('success');
Route::get('/pesanan', [StorefrontController::class, 'orders'])->name('orders');
Route::get('/pesanan/{number}', [StorefrontController::class, 'showOrder'])->name('orders.show');
Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
Route::get('/alamat', [ProfileController::class, 'address'])->name('address.edit');
Route::post('/alamat', [ProfileController::class, 'updateAddress'])->name('address.update');
Route::get('/metode-pembayaran', [ProfileController::class, 'payments'])->name('payments.edit');
Route::post('/metode-pembayaran', [ProfileController::class, 'updatePayment'])->name('payments.update');
Route::get('/voucher', [ProfileController::class, 'vouchers'])->name('vouchers');
Route::get('/favorit', [ProfileController::class, 'favorites'])->name('favorites');
Route::post('/favorit', [ProfileController::class, 'toggleFavorite'])->name('favorites.toggle');
Route::get('/notifikasi', [ProfileController::class, 'notifications'])->name('notifications');
Route::get('/ulasan', [ProfileController::class, 'reviews'])->name('reviews');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AdminController::class, 'login'])->name('login.store');
    Route::post('/keluar', [AdminController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'home'])->name('home');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{number}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::post('/pesanan/{number}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::get('/produk/tambah', [AdminController::class, 'productCreate'])->name('products.create');
    Route::post('/produk', [AdminController::class, 'productStore'])->name('products.store');
    Route::get('/produk/{slug}/ubah', [AdminController::class, 'productEdit'])->name('products.edit');
    Route::put('/produk/{slug}', [AdminController::class, 'productUpdate'])->name('products.save');
    Route::post('/produk/{slug}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/produk/{slug}', [AdminController::class, 'productDestroy'])->name('products.destroy');
    Route::get('/pelanggan', [AdminController::class, 'customers'])->name('customers');
    Route::get('/pelanggan/{email}', [AdminController::class, 'customerShow'])->name('customers.show')->where('email', '.*');
    Route::get('/laporan', [AdminController::class, 'report'])->name('report');
    Route::get('/cari', [AdminController::class, 'search'])->name('search');
});
