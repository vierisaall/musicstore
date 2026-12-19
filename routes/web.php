<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Pengunjung Umum & Pelanggan)
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/produk/{product}', [StoreController::class, 'show'])->name('products.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Fitur Pelanggan Member (Keranjang, Checkout, Pembayaran, Riwayat)
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CartController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');

    Route::get('/pesanan-saya', [CartController::class, 'orders'])->name('orders.index');
    Route::get('/nota/{payment}', [CartController::class, 'invoice'])->name('orders.invoice');

    // Dashboard Admin
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/kategori', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/admin/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    Route::post('/admin/produk', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::put('/admin/produk/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/produk/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
});