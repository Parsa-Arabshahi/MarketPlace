<?php

use App\Modules\Seller\Controllers\UpdateShippingController;
use Illuminate\Support\Facades\Route;

Route::patch('/seller/shipping', UpdateShippingController::class)
    ->middleware(['auth', 'role:seller'])
    ->name('seller.shipping.update');
