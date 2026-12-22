<?php

namespace App\Modules\Order\Models;

use App\Modules\Cart\Models\Cart;
use App\Modules\Identity\Models\User;
use App\Modules\Order\Enums\OrderStatus;
use App\Modules\Seller\Models\Seller;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['cart_id', 'user_id', 'seller_id', 'shipping_cost_toman', 'total_toman', 'status'];

    protected function casts(): array
    {
        return ['status' => OrderStatus::class, 'shipping_cost_toman' => 'integer', 'total_toman' => 'integer'];
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function isDraft(): bool
    {
        return $this->status === OrderStatus::DRAFT;
    }

    public function recalculateTotal(): void
    {
        $itemsTotal = $this->items()->get()->sum(fn ($item) => $item->quantity * $item->unit_price_toman);

        $this->update(['total_toman' => $itemsTotal + $this->shipping_cost_toman]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
