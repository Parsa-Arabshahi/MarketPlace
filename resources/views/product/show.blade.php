@extends('layouts.app')

@section('content')
    <div class="card p-4">
        <h1>{{ $product->name }}</h1>
        <p>Sold by {{ $product->seller->shop_name }}</p>
        <p>{{ $product->description }}</p>
        <h2>{{ number_format($product->price_toman) }} Toman</h2>
        <p>Available: {{ $product->stock }}</p>
        @auth
            @if(auth()->user()->isUser() && $product->stock>0)
                <form method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label for="quantity">Quantity</label>
                    <input id="quantity" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ old('quantity',1) }}" class="form-control mb-3" required>
                    <button class="btn btn-success">Add to cart</button>
                </form>
            @elseif($product->stock===0)
                <p>Out of stock.</p>
            @endif
        @else
            <a href="{{ route('login') }}">Login to order</a>
        @endauth
    </div>
@endsection
