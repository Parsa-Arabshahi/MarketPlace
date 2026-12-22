<?php

namespace App\Modules\Order\Controllers;

use App\Modules\Order\Models\Order;
use Illuminate\View\View;

class AdminOrderController
{
    public function index(): View
    {
        $orders = Order::query()
            ->with(['user', 'seller'])
            ->latest('id')
            ->paginate(20);

        return view('order.admin.index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        return view('order.show', ['order' => $order->load(['items', 'seller', 'user'])]);
    }
}
