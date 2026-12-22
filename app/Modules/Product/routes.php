<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Product\Controllers\{ProductController, SellerProductController};
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller'])->group(function () {
    Route::resource('products', SellerProductController::class)->except(['show']);
});
