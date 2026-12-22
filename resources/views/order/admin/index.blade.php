@extends('layouts.app')

@section('title', 'All orders | Marketplace')

@section('content')
    <h1 class="mb-3">All orders</h1>
    <div class="table-responsive border rounded bg-white mb-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">Customer</th>
                    <th scope="col">Seller</th>
                    <th scope="col">Created</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <th scope="row">
                            <a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a>
                        </th>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->seller->shop_name }}</td>
                        <td class="text-nowrap">{{ $order->created_at?->format('M j, Y') }}</td>
                        <td>{{ ucfirst($order->status->value) }}</td>
                        <td class="text-end text-nowrap">{{ number_format($order->total_toman) }} Toman</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-muted">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links('pagination::bootstrap-5') }}
@endsection
