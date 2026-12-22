<?php

namespace Tests\Feature;

use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\User;
use App\Modules\Order\Enums\OrderStatus;
use App\Modules\Order\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_view_orders_from_multiple_customers_and_sellers(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Name', 'Marketplace Admin')
            ->expectsQuestion('Email', 'admin@example.test')
            ->expectsQuestion('Password', 'admin test password')
            ->expectsQuestion('Confirm password', 'admin test password')
            ->assertSuccessful();

        $buyer = User::factory()->create(['name' => 'First customer', 'role' => Role::USER]);
        $seller = User::factory()->create(['role' => Role::SELLER])
            ->seller()->create(['shop_name' => 'First shop']);
        $product = $seller->products()->create([
            'name' => 'Keyboard',
            'price_toman' => 4900,
            'stock' => 10,
        ]);
        $order = app(OrderService::class)->placeOrder($buyer, $product->id, 2);

        $otherBuyer = User::factory()->create(['name' => 'Second customer']);
        $otherSeller = User::factory()->create(['role' => Role::SELLER])
            ->seller()->create(['shop_name' => 'Second shop']);
        $draft = $otherBuyer->orders()->create([
            'seller_id' => $otherSeller->id,
            'status' => OrderStatus::DRAFT,
            'total_toman' => 0,
        ]);

        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'admin test password',
        ])->assertRedirect(route('admin.orders.index'));

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSeeText(['First customer', 'First shop', '9,800 Toman', 'Pending'])
            ->assertSeeText(['Second customer', 'Second shop', 'Draft'])
            ->assertSee(route('admin.orders.show', $order))
            ->assertSee(route('admin.orders.show', $draft));

        $this->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSeeText('Keyboard')
            ->assertDontSeeText('Complete order');
    }

    public function test_guest_must_log_in_to_view_admin_orders(): void
    {
        $this->get(route('admin.orders.index'))->assertRedirect(route('login'));
        $this->get(route('admin.orders.show', 1))->assertRedirect(route('login'));
    }

    #[TestWith([Role::USER])]
    #[TestWith([Role::SELLER])]
    public function test_non_admin_cannot_view_admin_orders(Role $role): void
    {
        $seller = User::factory()->create(['role' => Role::SELLER])
            ->seller()->create(['shop_name' => 'Shop']);
        $user = $role === Role::SELLER ? $seller->user : User::factory()->create(['role' => Role::USER]);
        $order = User::factory()->create()->orders()->create([
            'seller_id' => $seller->id,
            'status' => OrderStatus::PENDING,
            'total_toman' => 100,
        ]);

        $this->actingAs($user)->get(route('admin.orders.index'))->assertForbidden();
        $this->get(route('admin.orders.show', $order))->assertForbidden();
    }

    public function test_public_registration_cannot_create_an_administrator(): void
    {
        $this->post(route('register'), [
            'name' => 'New admin',
            'email' => 'admin@example.test',
            'password' => 'admin test password',
            'password_confirmation' => 'admin test password',
            'role' => Role::ADMIN->value,
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'admin@example.test']);
    }
}
