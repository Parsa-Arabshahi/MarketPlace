<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Modules\Identity\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }
        DB::transaction(function () {
            $buyer = User::firstOrCreate(['email' => 'user@example.test'], [
                'name' => 'Demo User',
                'password' => 'password123',
                'role' => 'user',
            ]);
            $seller = User::firstOrCreate(['email' => 'seller@example.test'], [
                'name' => 'Demo Seller',
                'password' => 'password123',
                'role' => 'seller',
            ]);

            if (!$seller->isSeller()) {
                return;
            }
            $profile = $seller->seller()->firstOrCreate([], ['shop_name' => 'Demo Shop']);

            foreach ([['Keyboard', 490000, 10], ['Mouse', 190000, 20], ['Monitor', 1590000, 5]] as [$name, $price, $stock]) {
                $profile->products()->firstOrCreate(['name' => $name], ['price_toman' => $price, 'stock' => $stock]);
            }
        });
    }
}
