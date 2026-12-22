<?php

namespace App\Modules\Identity\Models;

use App\Modules\Cart\Models\Cart;
use App\Modules\Identity\Enums\Role;
use App\Modules\Order\Models\Order;
use App\Modules\Seller\Models\Seller;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, \Illuminate\Notifications\Notifiable;

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'email_verified_at' => 'datetime',
        ];
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function activeCart(): HasOne
    {
        return $this->hasOne(Cart::class)->where('active_slot', 1);
    }

    public function seller(): HasOne
    {
        return $this->hasOne(Seller::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isSeller(): bool
    {
        return $this->role === Role::SELLER;
    }

    public function isUser(): bool
    {
        return $this->role === Role::USER;
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN;
    }
}
