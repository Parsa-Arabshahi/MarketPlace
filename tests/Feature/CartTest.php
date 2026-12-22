<?php

namespace Tests\Feature;

use App\Modules\Identity\Models\User;
use App\Modules\Order\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function seller(string $name): User
    {
        $user = User::factory()->create(['role' => 'seller']);
        $user->seller()->create(['shop_name' => $name]);

        return $user;
    }

    public function test_multi_seller_checkout(): void
    {
        $buyer = User::factory()->create(['role' => 'user']);
        $seller = $this->seller('Shop A');
        $other = $this->seller('Shop B');
        $this->actingAs($seller)->patch('/seller/shipping', ['shipping_cost_toman' => -1])
            ->assertSessionHasErrors('shipping_cost_toman');
        $this->patch('/seller/shipping', ['shipping_cost_toman' => 500])
            ->assertRedirect('/seller/products');
        $this->get('/seller/products')->assertOk()->assertSeeText('Flat shipping fee (Toman per order)');
        $other->seller->update(['shipping_cost_toman' => 800]);
        $a = $seller->seller->products()->create(['name' => 'A', 'price_toman' => 1000, 'stock' => 10]);
        $b = $seller->seller->products()->create(['name' => 'B', 'price_toman' => 2000, 'stock' => 10]);
        $c = $other->seller->products()->create(['name' => 'C', 'price_toman' => 3000, 'stock' => 10]);
        $this->actingAs($buyer);
        foreach ([$a, $a, $b, $c] as $product) {
            $this->post('/cart/items', ['product_id' => $product->id, 'quantity' => 1])->assertRedirect('/cart');
        }
        $cart = $buyer->activeCart()->firstOrFail();
        $this->assertCount(2, $cart->orders);
        $this->assertSame(8300, $cart->total_toman);
        $this->assertSame(1300, $cart->shipping_cost_toman);
        $this->assertDatabaseCount('order_items', 3);
        $this->assertSame(10, $a->fresh()->stock);
        $order = $cart->orders()->where('seller_id', $seller->seller->id)->firstOrFail();
        $this->assertSame(500, $order->shipping_cost_toman);
        $this->actingAs($seller)->get('/seller/orders/'.$order->id)->assertForbidden();
        $this->patch('/seller/orders/'.$order->id.'/complete')->assertForbidden();
        $this->patch('/seller/shipping', ['shipping_cost_toman' => 900])->assertRedirect('/seller/products');
        $this->actingAs($buyer)->patch('/seller/shipping', ['shipping_cost_toman' => 0])->assertForbidden();
        $this->get('/cart')->assertOk()->assertSeeText([
            'Items subtotal: 7,000 Toman',
            'Total shipping: 1,300 Toman',
            'Grand total: 8,300 Toman',
        ]);
        $this->post('/cart/checkout', ['cart_id' => $cart->id])->assertRedirect('/cart/history');
        $this->assertDatabaseHas('carts', ['id' => $cart->id, 'status' => 'completed', 'active_slot' => null]);
        $this->assertSame(2, Order::where('status', 'pending')->count());
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'shipping_cost_toman' => 500, 'total_toman' => 4500]);
        $this->assertSame(8, $a->fresh()->stock);
        $this->post('/cart/checkout', ['cart_id' => $cart->id])->assertSessionHasErrors('cart');
        $this->assertSame(8, $a->fresh()->stock);
        $this->get('/cart')->assertOk();
        $this->assertDatabaseCount('carts', 2);
        $this->get('/cart/history')->assertOk()->assertSeeText('Total shipping: 1,300 Toman');
    }

    public function test_item_ownership_and_failed_checkout(): void
    {
        $buyer = User::factory()->create(['role' => 'user']);
        $stranger = User::factory()->create(['role' => 'user']);
        $seller = $this->seller('Shop');
        $seller->seller->update(['shipping_cost_toman' => 50]);
        $a = $seller->seller->products()->create(['name' => 'A', 'price_toman' => 100, 'stock' => 5]);
        $b = $seller->seller->products()->create(['name' => 'B', 'price_toman' => 200, 'stock' => 5]);
        $this->actingAs($buyer);
        foreach ([$a, $b] as $product) {
            $this->post('/cart/items', ['product_id' => $product->id, 'quantity' => 1])->assertRedirect();
        }
        $cart = $buyer->activeCart()->firstOrFail();
        $order = $cart->orders()->firstOrFail();
        $item = $order->items()->where('product_id', $a->id)->firstOrFail();
        $this->actingAs($stranger)->patch('/cart/items/'.$item->id, ['quantity' => 2])->assertNotFound();
        $this->delete('/cart/items/'.$item->id)->assertNotFound();
        $this->post('/cart/checkout', ['cart_id' => $cart->id])->assertNotFound();
        $this->actingAs($buyer)->patch('/cart/items/'.$item->id, ['quantity' => 2])->assertRedirect();
        $this->assertSame(450, $order->fresh()->total_toman);
        $b->update(['stock' => 0]);
        $this->post('/cart/checkout', ['cart_id' => $cart->id])->assertSessionHasErrors('cart');
        $this->assertSame(5, $a->fresh()->stock);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'draft']);
        foreach ($order->items as $line) {
            $this->delete('/cart/items/'.$line->id)->assertRedirect();
        }
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(0, $cart->fresh()->shipping_cost_toman);
    }
}
