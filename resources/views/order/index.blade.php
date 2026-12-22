@extends('layouts.app')

@section('content')
    <h1>{{ $sellerMode ? 'Received orders' : 'My orders' }}</h1>
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>{{ $sellerMode ? 'Customer' : 'Seller' }}</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $sellerMode ? $order->user->name : $order->seller->shop_name }}</td>
                        <td>{{ number_format($order->total_toman) }} Toman</td>
                        <td>{{ ucfirst($order->status->value) }}</td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{ route($sellerMode ? 'seller.orders.show' : 'orders.show',$order) }}">Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endsection
