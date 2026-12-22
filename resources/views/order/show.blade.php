@extends('layouts.app')

@section('content')
    <div class="card p-4">
        <h1>Order #{{ $order->id }}</h1>
        <p>Customer: {{ $order->user->name }}</p>
        <p>Seller: {{ $order->seller->shop_name }}</p>
        <p>Status: {{ ucfirst($order->status->value) }}</p>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->unit_price_toman) }} Toman</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="mb-1">Items subtotal: {{ number_format($order->total_toman - $order->shipping_cost_toman) }} Toman</p>
        <p class="mb-1">Shipping: {{ number_format($order->shipping_cost_toman) }} Toman</p>
        <h2>Total: {{ number_format($order->total_toman) }} Toman</h2>
        @can('update',$order)
            @if($order->status->value==='pending')
                <form method="POST" action="{{ route('seller.orders.complete',$order) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success">Complete order</button>
                </form>
            @endif
        @endcan
    </div>
@endsection
