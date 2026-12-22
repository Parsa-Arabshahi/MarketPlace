<?php

namespace App\Modules\Seller\Models;

use App\Modules\Identity\Models\User;
use App\Modules\Order\Models\Order;
use App\Modules\Product\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    protected $fillable = ['user_id', 'shop_name', 'description', 'shipping_cost_toman'];

    protected function casts(): array
    {
        return ['shipping_cost_toman' => 'integer'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
