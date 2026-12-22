@extends('layouts.app')
@section('content')
<h1>Purchase history</h1>
@forelse($carts as $cart)
    <div class="card p-3 mb-3">
        <h4>Cart #{{ $cart->id }}</h4>
        <p>{{ $cart->checked_out_at }}</p>
        @foreach($cart->orders as $order)
            <div class="border rounded p-3 mb-2">
                <a href="{{ route('orders.show', $order) }}">Order #{{ $order->id }}</a> · {{ $order->seller->shop_name }} · {{ $order->status->value }}
                @foreach($order->items as $item)
                    <div>{{ $item->product_name }} × {{ $item->quantity }}</div>
                @endforeach
                <strong>{{ number_format($order->total_toman) }} Toman</strong>
            </div>
        @endforeach
        <p class="mb-1">Total shipping: {{ number_format($cart->shipping_cost_toman) }} Toman</p>
        <h5>Total: {{ number_format($cart->total_toman) }} Toman</h5>
    </div>
@empty
    <p>No completed carts yet.</p>
@endforelse
{{ $carts->links() }}
@endsection
