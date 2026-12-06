<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;


Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.product');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::patch('products/{product}/stock', [ProductController::class, 'toggleStock'])->name('products.stock');
    Route::patch('product-images/{image}/cover', [ProductController::class, 'makeCover'])->name('products.images.cover');
    Route::delete('product-images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});
require __DIR__.'/auth.php';
