<?php

namespace App\Modules\Seller\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UpdateShippingController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_cost_toman' => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);

        $request->user()->seller->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Shipping fee updated.');
    }
}
