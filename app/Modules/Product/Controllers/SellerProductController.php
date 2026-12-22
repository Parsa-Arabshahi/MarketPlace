<?php

namespace App\Modules\Product\Controllers;

use App\Modules\Product\Models\Product;
use App\Modules\Product\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SellerProductController
{
    public function index(Request $request)
    {
        $seller = $request->user()->seller;

        return view('product.seller.index', [
            'seller' => $seller,
            'products' => $seller->products()->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('product.seller.create');
    }

    public function store(StoreProductRequest $request)
    {
        $request->user()->seller->products()->create($request->validated());

        return redirect()->route('seller.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);

        return view('product.seller.edit', compact('product'));
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);
        $product->update($request->validated());

        return redirect()->route('seller.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }
}
