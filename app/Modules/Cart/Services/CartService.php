<?php

namespace App\Modules\Cart\Services;

use App\Modules\Cart\Enums\CartStatus;
use App\Modules\Cart\Models\Cart;
use App\Modules\Identity\Models\User;
use App\Modules\Order\Enums\OrderStatus;
use App\Modules\Order\Models\Order;
use App\Modules\Order\Models\OrderItem;
use App\Modules\Product\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getActiveCart(User $user): Cart
    {
        abort_unless($user->isUser(), 403);

        return DB::transaction(function () use ($user) {
            User::query()->lockForUpdate()->findOrFail($user->id);

            return $user->carts()->firstOrCreate(['active_slot' => 1], ['status' => CartStatus::ACTIVE]);
        });
    }

    public function addToCart(User $user, int $productId, int $quantity): Order
    {
        return DB::transaction(function () use ($user, $productId, $quantity) {
            $cart = $this->getActiveCart($user);
            $product = Product::with('seller')->findOrFail($productId);
            $order = $cart->orders()->firstOrCreate(['seller_id' => $product->seller_id], [
                'user_id' => $user->id,
                'status' => OrderStatus::DRAFT,
                'shipping_cost_toman' => $product->seller->shipping_cost_toman,
                'total_toman' => 0,
            ]);
            abort_unless($order->isDraft(), 409);
            $item = $order->items()->where('product_id', $productId)->first();
            $newQuantity = ($item?->quantity ?? 0) + $quantity;
            $this->validateQuantity($product, $newQuantity, $quantity);
            $order->items()->updateOrCreate(['product_id' => $productId], [
                'product_name' => $product->name, 'quantity' => $newQuantity, 'unit_price_toman' => $product->price_toman,
            ]);
            $order->recalculateTotal();

            return $order->load('items');
        });
    }

    private function validateQuantity(Product $product, int $quantity, int $requested): void
    {
        if ($requested < 1 || $quantity < 1 || $quantity > $product->stock) {
            throw ValidationException::withMessages(['quantity' => 'Insufficient stock or invalid quantity.']);
        }
    }

    private function findItem(User $user, int $itemId): OrderItem
    {
        abort_unless($user->isUser(), 403);
        User::query()->lockForUpdate()->findOrFail($user->id);

        return OrderItem::query()->whereHas('order', fn ($q) => $q
            ->where('user_id', $user->id)->where('status', OrderStatus::DRAFT->value)
            ->whereHas('cart', fn ($c) => $c->where('user_id', $user->id)->where('active_slot', 1)))
            ->findOrFail($itemId);
    }

    public function updateItem(User $user, int $itemId, int $quantity): void
    {
        DB::transaction(function () use ($user, $itemId, $quantity) {
            $item = $this->findItem($user, $itemId);
            $product = Product::findOrFail($item->product_id);
            $this->validateQuantity($product, $quantity, $quantity);
            $item->update(['quantity' => $quantity, 'unit_price_toman' => $product->price_toman, 'product_name' => $product->name]);
            $item->order->recalculateTotal();
        });
    }

    public function removeItem(User $user, int $itemId): void
    {
        DB::transaction(function () use ($user, $itemId) {
            $item = $this->findItem($user, $itemId);
            $order = $item->order;
            $item->delete();
            if ($order->items()->exists()) {
                $order->recalculateTotal();
            } else {
                $order->delete();
            }
        });
    }
}
