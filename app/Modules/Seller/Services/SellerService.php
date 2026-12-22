<?php

namespace App\Modules\Seller\Services;

use App\Modules\Identity\Models\User;
use App\Modules\Seller\Models\Seller;

class SellerService
{
    public function createProfile(User $user, array $data): Seller
    {
        return $user->seller()->create(['shop_name' => $data['shop_name'], 'description' => $data['description'] ?? null]);
    }
}
