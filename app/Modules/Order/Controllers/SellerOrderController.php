<?php

namespace App\Modules\Order\Controllers;

use App\Modules\Order\Models\Order;
use App\Modules\Order\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SellerOrderController
{
    public function index(Request $request)
    {
        return view('order.index', ['orders' => $request->user()->seller->orders()->where('status', '!=', 'draft')->with('user')->latest()->paginate(10), 'sellerMode' => true]);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return view('order.show', ['order' => $order->load(['items', 'seller', 'user'])]);
    }

    public function complete(Order $order)
    {
        Gate::authorize('update', $order);
        $order->update(['status' => OrderStatus::COMPLETED]);

        return back()->with('success', 'Order completed.');
    }
}
