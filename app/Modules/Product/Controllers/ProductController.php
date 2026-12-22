<?php

namespace App\Modules\Product\Controllers;

use App\Modules\Product\Models\Product;

class ProductController
{
    public function index()
    {
        return view('product.index', ['products' => Product::with('seller')->latest()->paginate(12)]);
    }

    public function show(Product $product)
    {
        return view('product.show', ['product' => $product->load('seller')]);
    }
}
