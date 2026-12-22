<?php

namespace App\Modules\Order\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Order\Models\Order;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($order->isDraft()) { return false; }
        return $user->isSeller() ? $user->seller?->id === $order->seller_id : $user->isUser() && $user->id === $order->user_id;
    }

    public function update(User $user, Order $order): bool
    {
        return $order->status === \App\Modules\Order\Enums\OrderStatus::PENDING && $user->isSeller() && $user->seller?->id === $order->seller_id;
    }
}
