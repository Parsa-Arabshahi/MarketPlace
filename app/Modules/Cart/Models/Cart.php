<?php

namespace App\Modules\Cart\Models;

use App\Modules\Cart\Enums\CartStatus;
use App\Modules\Identity\Models\User;
use App\Modules\Order\Models\Order;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'status', 'active_slot', 'checked_out_at'];

    protected function casts(): array
    {
        return ['status' => CartStatus::class, 'checked_out_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isActive(): bool
    {
        return $this->status === CartStatus::ACTIVE;
    }

    public function getTotalTomanAttribute(): int
    {
        return (int) ($this->relationLoaded('orders')
            ? $this->orders->sum('total_toman')
            : $this->orders()->sum('total_toman'));
    }

    public function getShippingCostTomanAttribute(): int
    {
        return (int) ($this->relationLoaded('orders')
            ? $this->orders->sum('shipping_cost_toman')
            : $this->orders()->sum('shipping_cost_toman'));
    }
}
