<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

class WalletFactory extends Factory
{
    protected $model = Wallet::class;

    public function definition(): array
    {
        return [
            'uuid'            => fake()->uuid(),
            'user_id'         => User::factory(),
            'balance'         => fake()->randomElement([0, 5000, 10000, 25000, 50000, 100000]),
            'pending_balance' => 0,
            'currency'        => 'XAF',
            'status'          => 'active',
        ];
    }
}
