<?php
use Illuminate\Support\Facades\Route;
use App\Modules\Cart\Controllers\CartController;
Route::middleware(['auth', 'role:user'])->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::get('/history', [CartController::class, 'history'])->name('history');
    Route::post('/items', [CartController::class, 'store'])->name('store');
    Route::patch('/items/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/items/{item}', [CartController::class, 'destroy'])->name('destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});
