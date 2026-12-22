<?php

namespace App\Modules\Order\Services;

use App\Modules\Cart\Enums\CartStatus;
use App\Modules\Cart\Models\Cart;
use App\Modules\Identity\Models\User;
use App\Modules\Order\Enums\OrderStatus;
use App\Modules\Order\Models\Order;
use App\Modules\Product\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function checkout(User $user, int $cartId): Cart
    {
        abort_unless($user->isUser(), 403);

        return DB::transaction(function () use ($user, $cartId) {
            User::query()->lockForUpdate()->findOrFail($user->id);
            $cart = $user->carts()->with('orders.items')->findOrFail($cartId);
            if (! $cart->isActive() || $cart->orders->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Cart is empty or no longer active.']);
            }
            $ids = $cart->orders->flatMap(fn ($order) => $order->items)->pluck('product_id')->unique();
            $products = Product::query()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($cart->orders as $order) {
                if (! $order->isDraft() || $order->items->isEmpty()) {
                    throw ValidationException::withMessages(['cart' => 'Invalid order.']);
                }
                foreach ($order->items as $item) {
                    $product = $products->get($item->product_id);
                    if (! $product || (int) $product->seller_id !== (int) $order->seller_id || $item->quantity < 1 || $product->stock < $item->quantity) {
                        throw ValidationException::withMessages(['cart' => 'A product is unavailable or has insufficient stock.']);
                    }
                    if ($product->price_toman !== (int) $item->unit_price_toman) {
                        throw ValidationException::withMessages(['cart' => 'A price has changed. Update the item quantity to accept the current price.']);
                    }
                    $item->update(['product_name' => $product->name]);
                    $product->decrement('stock', $item->quantity);
                }
                $order->recalculateTotal();
                $order->update(['status' => OrderStatus::PENDING]);
            }
            $cart->update(['status' => CartStatus::COMPLETED, 'active_slot' => null, 'checked_out_at' => now()]);

            return $cart->fresh('orders.items');
        });
    }

    public function placeOrder(User $user, int $productId, int $quantity): Order
    {
        abort_unless($user->isUser(), 403);

        return DB::transaction(function () use ($user, $productId, $quantity) {
            $product = Product::with('seller')->lockForUpdate()->findOrFail($productId);

            if ($quantity < 1 || $product->stock < $quantity) {
                throw ValidationException::withMessages(['quantity' => 'Insufficient stock or invalid quantity.']);
            }
            $shippingCost = $product->seller->shipping_cost_toman;
            $order = Order::create([
                'user_id' => $user->id,
                'seller_id' => $product->seller_id,
                'shipping_cost_toman' => $shippingCost,
                'total_toman' => ($product->price_toman * $quantity) + $shippingCost,
                'status' => OrderStatus::PENDING,
            ]);
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $quantity,
                'unit_price_toman' => $product->price_toman,
            ]);
            $product->decrement('stock', $quantity);

            return $order;
        });
    }
}
