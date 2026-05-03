<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'completed', 'failed']);

        return [
            'uuid'              => fake()->uuid(),
            'reference'         => 'PAY-' . strtoupper(fake()->bothify('########')),
            'payer_id'          => User::factory(),
            'payable_type'      => \App\Models\Invoice::class,
            'payable_id'        => 1,
            'amount'            => fake()->randomElement([5000, 10000, 15000, 20000]),
            'currency'          => 'XAF',
            'gateway'           => fake()->randomElement(['mtn_money', 'airtel_money', 'orange_money']),
            'gateway_reference' => fake()->optional()->uuid(),
            'status'            => $status,
            'paid_at'           => $status === 'completed' ? now() : null,
        ];
    }
}
