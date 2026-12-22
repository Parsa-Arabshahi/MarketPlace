@extends('layouts.app')

@section('content')
    <h1>Products</h1>
    <div class="row g-3 my-2">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5">{{ $product->name }}</h2>
                        <p class="text-muted">{{ $product->seller->shop_name }}</p>
                        <p class="h4">{{ number_format($product->price_toman) }} Toman</p>
                        <p>Stock: {{ $product->stock }}</p>
                        <a class="btn btn-primary" href="{{ route('products.show',$product) }}">View product</a>
                    </div>
                </div>
            </div>
        @empty
            <p>No products available.</p>
        @endforelse
    </div>
    {{ $products->links() }}
@endsection
