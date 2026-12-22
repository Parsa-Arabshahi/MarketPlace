<?php

use Illuminate\Support\Facades\Route;
Route::redirect('/', '/products');
foreach (['Identity', 'Seller', 'Product', 'Order', 'Cart'] as $module) {
    require app_path("Modules/{$module}/routes.php");
}
