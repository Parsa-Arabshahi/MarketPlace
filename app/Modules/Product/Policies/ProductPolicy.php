<?php

namespace App\Modules\Product\Policies;

use App\Modules\Identity\Models\User;
use App\Modules\Product\Models\Product;

class ProductPolicy
{
    public function update(User $user, Product $product): bool
    {
        return $user->isSeller() && $user->seller?->id === $product->seller_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
