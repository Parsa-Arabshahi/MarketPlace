<?php

namespace App\Modules\Identity\Services;

use App\Modules\Identity\Models\User;
use App\Modules\Seller\Services\SellerService;
use Illuminate\Support\Facades\DB;

class RegisterService
{
    public function __construct(private SellerService $sellers)
    {
    }

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create(array_intersect_key($data, array_flip(['name', 'email', 'password', 'role'])));

            if ($user->isSeller()) {
                $this->sellers->createProfile($user, $data);
            }

            return $user;
        });
    }
}
