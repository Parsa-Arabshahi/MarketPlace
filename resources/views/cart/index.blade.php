@extends('layouts.app')
@section('content')
<h1>Shopping cart</h1>
@forelse($cart->orders as $order)
    <div class="card p-3 mb-3">
        <h4>{{ $order->seller->shop_name }}</h4>
        @foreach($order->items as $item)
            <div class="border-bottom py-3">
                <h5>{{ $item->product_name }}</h5>
                <p>{{ number_format($item->unit_price_toman) }} Toman each · Subtotal {{ number_format($item->quantity * $item->unit_price_toman) }} Toman</p>
                @if(!$item->product || $item->product->trashed() || $item->product->stock < $item->quantity)
                    <p class="text-danger">Unavailable or insufficient stock.</p>
                @elseif($item->product->price_toman !== (int) $item->unit_price_toman)
                    <p class="text-warning">Price changed to {{ number_format($item->product->price_toman) }} Toman. Update to accept.</p>
                @endif
                <div class="d-flex gap-2 flex-wrap">
                    @if($item->product && !$item->product->trashed())
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <input class="form-control" aria-label="Quantity" type="number" name="quantity" min="1" value="{{ $item->quantity }}" required>
                            <button class="btn btn-outline-primary">Update</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger">Remove</button>
                    </form>
                </div>
            </div>
        @endforeach
        <p class="mt-3 mb-1">Shipping: {{ number_format($order->shipping_cost_toman) }} Toman</p>
        <h5>Seller total: {{ number_format($order->total_toman) }} Toman</h5>
    </div>
@empty
    <p>Your cart is empty.</p>
@endforelse
@if($cart->orders->isNotEmpty())
    <p class="mb-1">Items subtotal: {{ number_format($cart->total_toman - $cart->shipping_cost_toman) }} Toman</p>
    <p class="mb-1">Total shipping: {{ number_format($cart->shipping_cost_toman) }} Toman</p>
    <h3>Grand total: {{ number_format($cart->total_toman) }} Toman</h3>
    <form method="POST" action="{{ route('cart.checkout') }}">
        @csrf
        <input type="hidden" name="cart_id" value="{{ $cart->id }}">
        <button class="btn btn-success">Checkout</button>
    </form>
@endif
<a href="{{ route('products.index') }}" class="btn btn-link">Continue shopping</a>
@endsection
