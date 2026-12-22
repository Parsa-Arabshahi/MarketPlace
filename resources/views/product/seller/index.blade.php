@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>My products</h1>
        <a class="btn btn-primary align-self-center" href="{{ route('seller.products.create') }}">Add product</a>
    </div>
    <form method="POST" action="{{ route('seller.shipping.update') }}" class="card p-3 mb-3">
        @csrf
        @method('PATCH')
        <label for="shipping_cost_toman" class="form-label">Flat shipping fee (Toman per order)</label>
        <div class="d-flex flex-wrap gap-2">
            <input id="shipping_cost_toman" name="shipping_cost_toman" type="number" min="0" max="100000000" step="1"
                value="{{ $seller->shipping_cost_toman }}" class="form-control w-auto" required>
            <button type="submit" class="btn btn-outline-primary">Save shipping fee</button>
        </div>
        <p class="form-text mb-0">Applies to new orders. Use 0 for free shipping.</p>
    </form>
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price_toman) }} Toman</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-warning btn-sm" href="{{ route('seller.products.edit',$product) }}">Edit</a>
                                <form method="POST" action="{{ route('seller.products.destroy',$product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No products yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
@endsection
