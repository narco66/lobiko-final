<?php

namespace Database\Factories;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupportTicketFactory extends Factory
{
    protected $model = SupportTicket::class;

    public function definition(): array
    {
        return [
            'uuid'        => fake()->uuid(),
            'number'      => 'TKT-' . strtoupper(fake()->bothify('######')),
            'user_id'     => User::factory(),
            'subject'     => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'category'    => fake()->randomElement(['general', 'payment', 'technical', 'medical']),
            'priority'    => fake()->randomElement(['low', 'normal', 'high']),
            'status'      => fake()->randomElement(['open', 'in_progress', 'resolved']),
        ];
    }
}
