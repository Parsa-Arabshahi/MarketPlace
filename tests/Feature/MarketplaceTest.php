<?php

namespace Tests\Feature;

use App\Modules\Identity\Models\User;
use App\Modules\Order\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $role, string $email): User
    {
        $user = User::create([
            'name' => $role,
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
        ]);

        if ($role === 'seller') {
            $user->seller()->create(['shop_name' => 'Shop '.$email]);
        }

        return $user;
    }

    public function test_seller_registration(): void
    {
        $this->post('/register', [
            'name' => 'Seller',
            'email' => 's@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'seller',
            'shop_name' => 'Shop',
        ])->assertRedirect('/seller/products');
        $this->assertDatabaseHas('sellers', ['shop_name' => 'Shop']);
        $this->assertAuthenticated();
    }

    public function test_order_and_ownership(): void
    {
        $seller = $this->account('seller', 's@example.test');
        $seller->seller->update(['shipping_cost_toman' => 700]);
        $other = $this->account('seller', 'o@example.test');
        $buyer = $this->account('user', 'b@example.test');
        $this->actingAs($seller)->post('/seller/products', [
            'name' => 'Keyboard',
            'price_toman' => 4900,
            'stock' => 10,
        ])->assertRedirect('/seller/products');
        $product = $seller->seller->products()->firstOrFail();
        $this->actingAs($other)->get('/seller/products/'.$product->id.'/edit')->assertForbidden();
        $this->actingAs($buyer)->post('/seller/products', ['name' => 'No'])->assertForbidden();
        $this->post('/orders', ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame(700, $order->shipping_cost_toman);
        $this->assertSame(10500, $order->total_toman);
        $this->assertSame(8, $product->fresh()->stock);
        $this->post('/orders', ['product_id' => $product->id, 'quantity' => 9])->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('orders', 1);
        $this->actingAs($other)->get('/seller/orders/'.$order->id)->assertForbidden();
        $this->actingAs($seller)->get('/seller/orders/'.$order->id)->assertOk();
        $this->patch('/seller/orders/'.$order->id.'/complete')->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
        $this->actingAs($buyer)->get('/orders/'.$order->id)->assertOk()
            ->assertSeeText(['Shipping: 700 Toman', 'Total: 10,500 Toman']);
    }
}
