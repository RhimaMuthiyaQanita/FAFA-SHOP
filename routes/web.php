<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;

// ─── Public ───────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/informasi', [HomeController::class, 'informasi'])->name('informasi');

// Katalog
Route::get('/koleksi-hijab',  [ProductController::class, 'hijab'])->name('koleksi.hijab');
Route::get('/koleksi-buket',  [ProductController::class, 'buket'])->name('koleksi.buket');
Route::get('/best-seller',    [ProductController::class, 'bestseller'])->name('bestseller');
Route::get('/produk/{slug}',  [ProductController::class, 'show'])->name('product.show');

// Search
Route::get('/cari', [SearchController::class, 'index'])->name('search');

// ─── Auth Required ────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Wishlist
    Route::get('/wishlist',            [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Order
    Route::get('/pesan',          [OrderController::class, 'create'])->name('order.create');
    Route::post('/pesan',         [OrderController::class, 'store'])->name('order.store');
    Route::get('/pesan/whatsapp', [OrderController::class, 'whatsapp'])->name('order.whatsapp');

    // Profile
    Route::get('/akun',             [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/akun',           [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/akun/password',  [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/akun',          [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
