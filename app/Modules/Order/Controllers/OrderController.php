<?php

namespace App\Modules\Order\Controllers;

use App\Modules\Order\Models\Order;
use App\Modules\Order\Requests\StoreOrderRequest;
use App\Modules\Order\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController
{
    public function index(Request $request)
    {
        return view('order.index', ['orders' => $request->user()->orders()->where('status', '!=', 'draft')->with('seller')->latest()->paginate(10), 'sellerMode' => false]);
    }

    public function store(StoreOrderRequest $request, OrderService $service)
    {
        $order = $service->placeOrder($request->user(), (int) $request->validated('product_id'), (int) $request->validated('quantity'));

        return redirect()->route('orders.show', $order)->with('success', 'Order placed.');
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return view('order.show', ['order' => $order->load(['items', 'seller', 'user'])]);
    }
}
